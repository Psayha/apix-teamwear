<?php
if (!isset($kind)) { http_response_code(404); exit; }
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';
use Bitrix\Main\Config\Option;
\Bitrix\Main\Loader::includeModule('iblock');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$parts = explode('/', trim($path,'/'));
$slug = $parts[1] ?? '';
$catalog = (int)Option::get('main','apix_catalog_id');
$cases = (int)Option::get('main','apix_cases_id');
$titles = ['catalog'=>'Каталог спортивной одежды','production'=>'Производство спортивной формы','contacts'=>'Контакты APIX','prices'=>'Расчёт стоимости пошива спортивной формы','cases'=>'Наши работы'];
$title = $titles[$kind] ?? '';
$description = ['catalog'=>'Выберите экипировку по виду спорта или типу изделия.','prices'=>'Состав комплекта, тираж и нанесение определяют стоимость пошива.','cases'=>'Игровая и тренировочная форма в фотографиях и историях команд.','production'=>'Как в Чебоксарах шьют одежду в цветах команды.','contacts'=>'Связаться с производством APIX в Чебоксарах.'][$kind] ?? '';
$pagesId = (int)Option::get('main','apix_pages_id');
$tree=apixCatalogTree();
$page=null;
if ($kind==='catalog' && isset($tree['paths'][$path])) {
    $page=CIBlockElement::GetList([],['IBLOCK_ID'=>$pagesId,'ID'=>$tree['paths'][$path],'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'],
        false,false,['ID','NAME','CODE','PREVIEW_TEXT','PROPERTY_SPORT_PAGE'])->Fetch();
}
$detail = $kind === 'product' || ($kind === 'cases' && $slug !== '');
$item = false;
if ($detail && $slug !== '') {
    $item=CIBlockElement::GetList([],['IBLOCK_ID'=>$kind==='cases'?$cases:$catalog,'=CODE'=>$slug,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,false,['ID','NAME','PREVIEW_TEXT'])->Fetch();
}
$invalid = ($kind==='catalog' && $path!=='/catalog/' && !$page) || count($parts)>2 || ($detail && !$item) || (!$detail && $slug && ($kind!=='catalog' || !$page));
if ($invalid) {
    require $_SERVER['DOCUMENT_ROOT'].'/local/apix/not-found.php';
    require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'; return;
}
if ($detail) {
    $seo=(new \Bitrix\Iblock\InheritedProperty\ElementValues($kind==='cases'?$cases:$catalog,$item['ID']))->getValues();
    $title=($seo['ELEMENT_PAGE_TITLE'] ?? '') ?: $item['NAME']; $description=strip_tags($item['PREVIEW_TEXT'] ?: $title.' — индивидуальный пошив APIX.'); }
elseif ($page) {
    $seo=(new \Bitrix\Iblock\InheritedProperty\ElementValues($pagesId,$page['ID']))->getValues();
    $title=($seo['ELEMENT_PAGE_TITLE'] ?? '') ?: $page['NAME'];
    $description=strip_tags($page['PREVIEW_TEXT'] ?: $title.'. Выберите изделия и обсудите условия пошива для команды.');
}
require __DIR__.'/collection.php';
$seo['ELEMENT_META_TITLE'] = $entry['V2_HEADLINE'] ?: ($seo['ELEMENT_META_TITLE'] ?? '');
if ($entry['V2_ANSWER']) $description=$entry['V2_ANSWER'];
if ($kind==='product') $title=apixProductTitle($entry,$seo);
$APPLICATION->SetTitle($title);
$APPLICATION->SetPageProperty('title',($seo['ELEMENT_META_TITLE'] ?? '') ?: $title.' — APIX');
$APPLICATION->SetPageProperty('description', ($entry['SEO_DESCRIPTION'] ?? '') ?: ($seo['ELEMENT_META_DESCRIPTION'] ?? '') ?: $description);
$canonical=$page ? $tree['pages'][$page['ID']]['url'] : '/'.$kind.'/'.($slug!==''?rawurlencode($slug).'/':'');
$APPLICATION->AddHeadString('<link rel="canonical" href="https://apixsport.ru'.$canonical.'">',true);
$crumbs = [['/', 'Главная']];
$branch=$tree['pages'][$page['ID'] ?? $primary['ID'] ?? 0] ?? null;
if ($branch) {
    $crumbs[]=[$branch['parent'],$tree['roots'][$branch['parent']]['title']];
    if ($kind==='product') $crumbs[]=[$branch['url'],$branch['label']];
} elseif ($slug!=='') {
    $crumbs[]=$kind==='cases' ? ['/cases/','Наши работы'] : ['/catalog/','Каталог'];
}
$crumbs[] = [$canonical, $title];
$breadcrumbs = [];
foreach ($crumbs as $i=>[$url,$label]) {
    $breadcrumbs[] = ['@type'=>'ListItem','position'=>$i+1,'name'=>$label,'item'=>'https://apixsport.ru'.$url];
}
$APPLICATION->AddHeadString('<script type="application/ld+json">'.json_encode([
    '@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$breadcrumbs
], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).'</script>',true);
function apixList($block,$kind,$filter=[]) {
    global $APPLICATION;
    $GLOBALS['apixListFilter']=$filter;
    $APPLICATION->IncludeComponent('bitrix:news.list','apix',[
        'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>$block,'NEWS_COUNT'=>100,'SORT_BY1'=>'SORT','SORT_ORDER1'=>'ASC',
        'FIELD_CODE'=>['CODE','PREVIEW_PICTURE','DETAIL_PICTURE'],'PROPERTY_CODE'=>['SPORT','CAPTION'],
        'SET_TITLE'=>'N','INCLUDE_IBLOCK_INTO_CHAIN'=>'N','SET_META_DESCRIPTION'=>'N','SET_META_KEYWORDS'=>'N',
        'SET_BROWSER_TITLE'=>'N','FILTER_NAME'=>'apixListFilter','CACHE_FILTER'=>'Y','CACHE_GROUPS'=>'Y','CACHE_TYPE'=>'A',
        'DISPLAY_BOTTOM_PAGER'=>'Y','APIX_KIND'=>$kind
    ]);
}
?>
<div class="apix-page" data-page-sport="<?= htmlspecialcharsbx($page['PROPERTY_SPORT_PAGE_VALUE'] ?? '') ?>"><div role="navigation" class="crumb" aria-label="Хлебные крошки"><?php foreach ($crumbs as $index=>[$url,$label]): ?>
<?php if ($index) echo ' / '; if ($index === count($crumbs)-1): ?><span aria-current="page"><?=htmlspecialcharsbx($label)?></span><?php else: ?><a href="<?=htmlspecialcharsbx($url)?>"><?=htmlspecialcharsbx($label)?></a><?php endif; endforeach; ?></div>
<?php require __DIR__.'/collection-view.php'; ?></div>
<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
