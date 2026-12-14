<?php
use Bitrix\Main\Config\Option;
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
require_once __DIR__.'/home-thumbs.php';
\Bitrix\Main\Loader::includeModule('iblock');
$homePages=['sport'=>[],'clothes'=>[],'directions'=>[]];
$pagesId=(int)Option::get('main','apix_pages_id');
$rows=CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'],['IBLOCK_ID'=>$pagesId,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,false,
    ['ID','CODE','NAME','PREVIEW_PICTURE','PROPERTY_SHORT_NAME','PROPERTY_HOME_BLOCKS']);
$placements=[];
$enums=CIBlockPropertyEnum::GetList([],['IBLOCK_ID'=>$pagesId,'CODE'=>'HOME_BLOCKS']);
while ($enum=$enums->Fetch()) $placements[$enum['ID']]=$enum['XML_ID'];
while ($row=$rows->Fetch()) {
    $row['URL']=apixCatalogTree()['pages'][$row['ID']]['url'] ?? null;
    if (!$row['URL']) continue;
    foreach ((array)$row['PROPERTY_HOME_BLOCKS_ENUM_ID'] as $enumId) {
        $group=$placements[$enumId] ?? '';
        if (isset($homePages[$group])) $homePages[$group][$row['ID']]=$row;
    }
}
function apixHomePageName($page) { return htmlspecialcharsbx($page['PROPERTY_SHORT_NAME_VALUE'] ?: $page['NAME']); }
function apixHomePageUrl($page) { return htmlspecialcharsbx($page['URL']); }
