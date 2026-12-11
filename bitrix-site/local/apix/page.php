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
$sections = [];
$rows = CIBlockSection::GetList(['SORT'=>'ASC'],['IBLOCK_ID'=>$catalog,'GLOBAL_ACTIVE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,['ID','CODE','NAME','DESCRIPTION','UF_APIX_SPORT']);
while ($row=$rows->Fetch()) { $sections[$row['CODE']]=$row; }
$section = $sections[$slug] ?? null;
$detail = $kind === 'product' || ($kind === 'cases' && $slug !== '');
$item = false;
if ($detail && $slug !== '') {
    $item=CIBlockElement::GetList([],['IBLOCK_ID'=>$kind==='cases'?$cases:$catalog,'=CODE'=>$slug,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,false,['ID','NAME','PREVIEW_TEXT'])->Fetch();
}
$invalid = count($parts)>2 || ($detail && !$item) || (!$detail && $slug && ($kind!=='catalog' || !$section));
if ($invalid) {
    CHTTP::SetStatus('404 Not Found');
    $APPLICATION->SetTitle('Страница не найдена');
    echo '<h1>Страница не найдена</h1><a href="/catalog/">Каталог</a>';
    require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'; return;
}
if ($detail) { $title=$item['NAME']; $description=strip_tags($item['PREVIEW_TEXT'] ?: $title.' — индивидуальный пошив APIX.'); }
elseif ($section) { $title=$section['NAME']; $description=strip_tags($section['DESCRIPTION']); }
$APPLICATION->SetTitle($title);
$APPLICATION->SetPageProperty('title',$title.' — APIX');
$APPLICATION->SetPageProperty('description',$description);
$canonical='/'.$kind.'/'.($slug!==''?rawurlencode($slug).'/':'');
$APPLICATION->AddHeadString('<link rel="canonical" href="https://apixsport.ru'.$canonical.'">',true);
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
<div class="apix-page"><div class="crumb"><a href="/">Главная</a> / <?= htmlspecialcharsbx($title) ?></div>
<?php if ($detail):
    $APPLICATION->IncludeComponent('bitrix:news.detail','apix',[
        'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>$kind==='cases'?$cases:$catalog,'ELEMENT_ID'=>$item['ID'],'APIX_KIND'=>$kind,
        'FIELD_CODE'=>['DETAIL_PICTURE','PREVIEW_PICTURE','DETAIL_TEXT'],'PROPERTY_CODE'=>['SPORT','CAPTION'],
        'SET_TITLE'=>'N','SET_META_DESCRIPTION'=>'N','SET_BROWSER_TITLE'=>'N','CACHE_GROUPS'=>'Y','CACHE_TYPE'=>'A'
    ]);
else: ?>
<h1><?= htmlspecialcharsbx($title) ?></h1>
<p><?= htmlspecialcharsbx($description) ?></p>
<?php if ($kind==='catalog'): ?>
<div class="tag-groups"><?php foreach (['Виды спорта','Изделия'] as $group=>$heading): ?>
<h2><?= $heading ?></h2><div class="filters"><?php foreach ($sections as $code=>$entry):
    if ((int)empty($entry['UF_APIX_SPORT']) !== $group) continue; ?>
<a class="filter" href="/catalog/<?= rawurlencode($code) ?>/" <?= $code===$slug?'aria-current="page"':'' ?>><?= htmlspecialcharsbx($entry['NAME']) ?></a>
<?php endforeach; ?></div><?php endforeach; ?></div>
<section id="catalog"><div class="products"><?php apixList($catalog,'catalog',$section?($section['UF_APIX_SPORT']?['PROPERTY_SPORT'=>$section['UF_APIX_SPORT']]:['SECTION_ID'=>$section['ID']]):[]); ?></div></section>
<?php elseif ($kind==='cases'): ?>
<div class="case-blog"><?php apixList($cases,'cases'); ?></div>
<?php elseif ($kind==='prices'):
$APPLICATION->IncludeComponent('bitrix:main.include','',['AREA_FILE_SHOW'=>'file','PATH'=>'/include/apix/prices.php']); ?>
<h2>Рассчитать по изделию</h2><div class="price-list"><?php apixList($catalog,'price'); ?></div>
<?php else:
$APPLICATION->IncludeComponent('bitrix:main.include','',['AREA_FILE_SHOW'=>'file','PATH'=>'/include/apix/'.($kind==='production'?'factory':'address').'.php']);
endif; endif; ?></div>
<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
