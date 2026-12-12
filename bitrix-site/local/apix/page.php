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
$titles = ['catalog'=>'Каталог спортивной одежды','production'=>'Производство спортивной формы','contacts'=>'Контакты APIX','prices'=>'Стоимость пошива спортивной формы','cases'=>'Наши работы'];
$title = $titles[$kind] ?? '';
$description = ['catalog'=>'Выберите экипировку по виду спорта или типу изделия.','prices'=>'Состав комплекта, тираж и нанесение определяют стоимость пошива.','cases'=>'Игровая и тренировочная форма в фотографиях и историях команд.','production'=>'Как в Чебоксарах шьют одежду в цветах команды.','contacts'=>'Связаться с производством APIX в Чебоксарах.'][$kind] ?? '';
$pagesId = (int)Option::get('main','apix_pages_id');
$pages = [];
if ($kind === 'catalog' && $pagesId) {
    $rows = CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'], ['IBLOCK_ID'=>$pagesId,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'], false, false, ['ID','NAME','CODE','PREVIEW_TEXT','PROPERTY_SPORT_PAGE','PROPERTY_SHORT_NAME']);
    while ($row=$rows->Fetch()) $pages[$row['CODE']]=$row;
}
$page = $pages[$slug] ?? null;
$detail = $kind === 'product' || ($kind === 'cases' && $slug !== '');
$item = false;
if ($detail && $slug !== '') {
    $item=CIBlockElement::GetList([],['IBLOCK_ID'=>$kind==='cases'?$cases:$catalog,'=CODE'=>$slug,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,false,['ID','NAME','PREVIEW_TEXT'])->Fetch();
}
$invalid = count($parts)>2 || ($detail && !$item) || (!$detail && $slug && ($kind!=='catalog' || !$page));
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
$preview = defined('APIX_COLLECTION_PREVIEW');
if ($preview) {
    require __DIR__.'/collection.php';
    $seo['ELEMENT_META_TITLE'] = $entry['V2_HEADLINE'] ?: ($seo['ELEMENT_META_TITLE'] ?? '');
    if ($entry['V2_ANSWER']) $description=$entry['V2_ANSWER'];
    if ($kind==='product') $title=$item['NAME'].' на заказ';
}
$APPLICATION->SetTitle($title);
$APPLICATION->SetPageProperty('title',($seo['ELEMENT_META_TITLE'] ?? '') ?: $title.' — APIX');
$APPLICATION->SetPageProperty('description',($seo['ELEMENT_META_DESCRIPTION'] ?? '') ?: $description);
$canonical='/'.$kind.'/'.($slug!==''?rawurlencode($slug).'/':'');
$APPLICATION->AddHeadString('<link rel="canonical" href="https://apixsport.ru'.$canonical.'">',true);
$crumbs = [['/', 'Главная']];
if ($slug !== '') {
    $crumbs[] = $kind === 'cases' ? ['/cases/', 'Наши работы'] : ['/catalog/', 'Каталог'];
}
if ($preview && !empty($primary)) $crumbs[] = ['/catalog/'.$primary['CODE'].'/', $primary['SHORT_NAME'] ?: $primary['NAME']];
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
<?php if ($preview): ?>
<?php require __DIR__.'/collection-view.php'; ?>
<?php elseif ($detail):
    $APPLICATION->IncludeComponent('bitrix:news.detail','apix',[
        'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>$kind==='cases'?$cases:$catalog,'ELEMENT_ID'=>$item['ID'],'APIX_KIND'=>$kind,
        'FIELD_CODE'=>['DETAIL_PICTURE','PREVIEW_PICTURE','DETAIL_TEXT'],'PROPERTY_CODE'=>['SPORT','CAPTION'],
        'SET_TITLE'=>'N','SET_META_DESCRIPTION'=>'N','SET_BROWSER_TITLE'=>'N','CACHE_GROUPS'=>'Y','CACHE_TYPE'=>'A'
    ]);
else: ?>
<?php if ($page):
    $APPLICATION->IncludeComponent('bitrix:news.detail','catalog-page',[
        'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>$pagesId,'ELEMENT_ID'=>$page['ID'],'SET_TITLE'=>'N','SET_BROWSER_TITLE'=>'N',
        'SET_META_DESCRIPTION'=>'N','SET_META_KEYWORDS'=>'N','INCLUDE_IBLOCK_INTO_CHAIN'=>'N','ADD_ELEMENT_CHAIN'=>'N',
        'CACHE_TYPE'=>'A','CACHE_GROUPS'=>'Y','APIX_TITLE'=>$title
    ]);
else: ?>
<h1><?= htmlspecialcharsbx($title) ?></h1>
<p><?= htmlspecialcharsbx($description) ?></p>
<?php endif; if ($kind==='catalog'): ?>
<?php if (!$page): ?>
<div class="tag-groups"><?php foreach (['Виды спорта','Изделия'] as $group=>$heading): ?>
<h2><?= $heading ?></h2><div class="filters"><?php foreach ($pages as $code=>$entry):
    if ((int)empty($entry['PROPERTY_SPORT_PAGE_VALUE']) !== $group) continue; ?>
<a class="filter" href="/catalog/<?= rawurlencode($code) ?>/" <?= $code===$slug?'aria-current="page"':'' ?>><?= htmlspecialcharsbx($entry['NAME']) ?></a>
<?php endforeach; ?></div><?php endforeach; ?></div><?php endif; ?>
<section id="catalog"><div class="products"><?php apixList($catalog,'catalog',$page?['PROPERTY_PAGES'=>$page['ID']]:[]); ?></div></section>
<?php elseif ($kind==='cases'): ?>
<div class="case-blog"><?php apixList($cases,'cases'); ?></div>
<?php elseif ($kind==='prices'):
$APPLICATION->IncludeComponent('bitrix:main.include','',['AREA_FILE_SHOW'=>'file','PATH'=>'/include/apix/prices.php']); ?>
<h2>Рассчитать по изделию</h2><div class="price-list"><?php apixList($catalog,'price'); ?></div>
<?php else:
$APPLICATION->IncludeComponent('bitrix:main.include','',['AREA_FILE_SHOW'=>'file','PATH'=>'/include/apix/'.($kind==='production'?'factory':'address').'.php']);
endif; endif;
if (!$preview) {
$guide = ['catalog/hokkey'=>'hockey-category','product/hockey'=>'hockey-product','cases/ice'=>'hockey-case','prices/'=>'quote-prices'][$kind.'/'.$slug] ?? '';
if ($guide) $APPLICATION->IncludeComponent('bitrix:main.include','',['AREA_FILE_SHOW'=>'file','PATH'=>'/include/apix/'.$guide.'.php'],false);
require_once __DIR__.'/faq.php';
apixFaq($detail ? ($kind==='cases'?$cases:$catalog) : $pagesId, $detail ? $item['ID'] : ($page['ID'] ?? 0), $kind);
}
?></div>
<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
