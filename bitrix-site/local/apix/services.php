<?php
use Bitrix\Main\Config\Option;
use Bitrix\Main\Page\Asset;
use Bitrix\Iblock\InheritedProperty\ElementValues;

if (!in_array($serviceCode ?? '', ['teamwear','sewing','printing','sizes','brands','order','delivery'], true)) {
    http_response_code(404);
    exit;
}
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';
require_once __DIR__.'/collection-media.php';
require_once __DIR__.'/faq.php';

$service=apixStatic($serviceCode);
$servicePath='/'.$serviceCode.'/';
if (!$service || !in_array(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),[$servicePath,$servicePath.'index.php'],true)) {
    require __DIR__.'/not-found.php';
    require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
    return;
}

$block=(int)Option::get('main','apix_static_id');
$id=(int)$service['ID'];
$media=CIBlockElement::GetList([],['IBLOCK_ID'=>$block,'ID'=>$id,'CHECK_PERMISSIONS'=>'Y'],false,false,['PREVIEW_PICTURE'])->Fetch();
$seo=(new ElementValues($block,$id))->getValues();
$title=($seo['ELEMENT_PAGE_TITLE'] ?? '') ?: $service['NAME'];
$intro=trim($service['V2_ANSWER'] ?? '');
$action=trim($service['V2_ACTION_TEXT'] ?? '');
$notes=is_array($service['GUIDE_ROWS'] ?? null) ? $service['GUIDE_ROWS'] : [];
$tree=apixCatalogTree();
$children=$tree['roots'][$servicePath]['children'] ?? [];
$links=[];
foreach ((array)($service['GUIDE_LINKS'] ?? []) as $link) {
    if (is_array($link) && ($link[1]==='/catalog/' || !str_starts_with($link[1],'/catalog/')) && preg_match('~^/(?!/)[a-zA-Z0-9_/#-]*$~D',$link[1])) $links[$link[1]]=$link[0];
}
$chart=[];
if ($serviceCode==='sizes' && trim($service['SIZE_CHART'] ?? '')!=='') {
    // Excel pastes tab-delimited data. Do not silently shift cells of an incomplete size row.
    foreach (preg_split('/\R/u',$service['SIZE_CHART']) as $line) {
        if (trim($line)==='') continue;
        $cells=array_map('trim',preg_split('/[|\t]/',$line));
        if (count($cells)<2 || ($chart && count($cells)!==count($chart[0])) || in_array('',$cells,true)) {
            $chart=[];
            break;
        }
        $chart[]=$cells;
    }
}
$APPLICATION->SetTitle($title);
$APPLICATION->SetPageProperty('title',($service['V2_HEADLINE'] ?? '') ?: ($seo['ELEMENT_META_TITLE'] ?? '') ?: $title.' — APIX');
$APPLICATION->SetPageProperty('description',($service['SEO_DESCRIPTION'] ?? '') ?: ($seo['ELEMENT_META_DESCRIPTION'] ?? '') ?: ($intro ?: $title.' — APIX'));
$APPLICATION->AddHeadString('<link rel="canonical" href="https://apixsport.ru'.$servicePath.'">',true);
$APPLICATION->AddHeadString('<script type="application/ld+json">'.json_encode([
    '@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
        ['@type'=>'ListItem','position'=>1,'name'=>'Главная','item'=>'https://apixsport.ru/'],
        ['@type'=>'ListItem','position'=>2,'name'=>$title,'item'=>'https://apixsport.ru'.$servicePath]
    ]
],JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).'</script>',true);
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/services.css');
apixEditStatic($serviceCode,'Содержание страницы');
apixEditArea('guide-intro','static',$id,'Изменить заголовок, фото и ссылки');
apixEditArea('guide-info','static',$id,'Изменить содержание');
apixEditArea('faq','static',$id,'Изменить вопросы и ответы');
?>
<div class="apix-page">
    <div role="navigation" class="crumb" aria-label="Хлебные крошки">
        <a href="/">Главная</a> / <span aria-current="page"><?=htmlspecialcharsbx($title)?></span>
    </div>
    <div class="collection guide guide-<?=$serviceCode?>" data-kind="<?=$serviceCode?>" data-direction="<?=htmlspecialcharsbx($service['NAME'])?>">
        <div id="guide-intro">
            <div class="guide-hero">
                <div>
                    <h1><?=htmlspecialcharsbx($title)?></h1>
                    <?php if ($intro!==''): ?><p class="collection-intro"><?=nl2br(htmlspecialcharsbx($intro))?></p><?php endif; ?>
                    <?php if ($action!==''): ?><a href="/#contact" class="btn" data-origin="Первый экран" data-request="<?=htmlspecialcharsbx($service['NAME'])?>"><?=htmlspecialcharsbx($action)?></a><?php endif; ?>
                </div>
                <?php if (!empty($media['PREVIEW_PICTURE'])): ?>
                    <div class="guide-photo"><?php collectionImage($media['PREVIEW_PICTURE'],($service['GUIDE_ALT'] ?? '') ?: $title,true); ?></div>
                <?php endif; ?>
            </div>
            <?php if ($children): ?>
                <nav class="guide-links" aria-label="Подразделы">
                    <?php foreach ($children as $url=>$name): ?>
                        <a<?=apixDirectionArea(['ID'=>$tree['paths'][$url]],'guide')?> href="<?=htmlspecialcharsbx($url)?>"><?=htmlspecialcharsbx($name)?></a>
                    <?php endforeach; ?>
                </nav>
            <?php elseif ($links): ?>
                <div class="guide-links"><?php apixNavLinks($links); ?></div>
            <?php endif; ?>
        </div>
        <div id="guide-info">
            <?php if (count($chart)>1): ?>
                <div class="guide-chart" role="region" aria-label="<?=htmlspecialcharsbx($title)?>" tabindex="0">
                    <table>
                        <?php if (!empty($service['SIZE_CHART_INFO'])): ?><caption><?=htmlspecialcharsbx($service['SIZE_CHART_INFO'])?></caption><?php endif; ?>
                        <thead><tr><?php foreach (array_shift($chart) as $cell): ?><th scope="col"><?=htmlspecialcharsbx($cell)?></th><?php endforeach; ?></tr></thead>
                        <tbody><?php foreach ($chart as $row): ?>
                            <tr><th scope="row"><?=htmlspecialcharsbx(array_shift($row))?></th>
                            <?php foreach ($row as $cell): ?><td><?=htmlspecialcharsbx($cell)?></td><?php endforeach; ?></tr>
                        <?php endforeach; ?></tbody>
                    </table>
                </div>
            <?php elseif ($serviceCode==='sizes' && trim($service['SIZE_CHART'] ?? '')!=='' && $APPLICATION->GetShowIncludeAreas()): ?>
                <p class="apix-editor-note">Проверьте размерную сетку. Нужны заголовки и хотя бы одна строка размеров с тем же количеством непустых ячеек.</p>
            <?php endif; ?>
            <?php if ($notes): ?>
                <section class="guide-body">
                    <?php if (!empty($service['V2_QUESTION'])): ?><h2><?=htmlspecialcharsbx($service['V2_QUESTION'])?></h2><?php endif; ?>
                    <?php if ($serviceCode==='sizes'): ?>
                        <table class="guide-measures">
                            <tbody><?php foreach ($notes as [$label,$value]): ?>
                                <tr><th scope="row"><?=htmlspecialcharsbx($label)?></th><td><?=nl2br(htmlspecialcharsbx($value))?></td></tr>
                            <?php endforeach; ?></tbody>
                        </table>
                    <?php else: ?>
                        <dl class="guide-notes">
                            <?php foreach ($notes as [$label,$value]): ?>
                                <div><dt><?=htmlspecialcharsbx($label)?></dt><dd><?=nl2br(htmlspecialcharsbx($value))?></dd></div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
            <?php if ($children && $links): ?>
                <nav class="guide-links" aria-label="По теме"><?php apixNavLinks(array_diff_key($links,$children)); ?></nav>
            <?php endif; ?>
            <?php if (trim($service['TEXT'])!==''): ?>
                <div class="collection-total">
                    <p><?=nl2br(htmlspecialcharsbx($service['TEXT']))?></p>
                    <?php if ($action!==''): ?><a class="btn" href="/#contact" data-request="<?=htmlspecialcharsbx($service['NAME'])?>"><?=htmlspecialcharsbx($action)?></a><?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
        require_once __DIR__.'/seo-text.php';
        apixSeoText($service, 'static');
        apixFaq($block,$id,$serviceCode);
        ?>
    </div>
</div>
<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
