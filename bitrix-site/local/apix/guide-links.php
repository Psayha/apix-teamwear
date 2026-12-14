<?php
use Bitrix\Main\Config\Option;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

const APIX_CATALOG_ROOTS=['teamwear','sewing','printing'];

// Only published APIX destinations may appear in menus or the public sitemap.
function apixGuidePages(): array {
    static $links;
    if (isset($links)) return $links;
    $links=[];
    $block=(int)Option::get('main','apix_static_id');
    if (!$block) return [];
    $codes=[...APIX_CATALOG_ROOTS,'brands','blog','order','sizes','delivery'];
    $rows=CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'],[
        'IBLOCK_ID'=>$block, 'CODE'=>$codes, 'ACTIVE'=>'Y', 'ACTIVE_DATE'=>'Y',
        'CHECK_PERMISSIONS'=>'Y', 'PERMISSIONS_BY'=>0, 'MIN_PERMISSION'=>'R'
    ],false,false,['ID','NAME','CODE']);
    while ($row=$rows->Fetch()) {
        if (in_array($row['CODE'],$codes,true)) $links[$row['ID']]=['url'=>'/'.$row['CODE'].'/','name'=>$row['NAME']];
    }
    return $links;
}

function apixGuideLinks(): array {
    return array_column(apixGuidePages(),'name','url');
}

// The same Bitrix section membership drives every public link and the route lookup.
function apixCatalogTree(): array {
    static $tree;
    if (isset($tree)) return $tree;
    $tree=['roots'=>[],'pages'=>[],'paths'=>[]];
    $block=(int)Option::get('main','apix_pages_id');
    if (!$block) return $tree;
    $guides=apixGuideLinks();
    $parents=[];
    $sections=CIBlockSection::GetList(['SORT'=>'ASC','ID'=>'ASC'],[
        'IBLOCK_ID'=>$block,'GLOBAL_ACTIVE'=>'Y','DEPTH_LEVEL'=>1,'CHECK_PERMISSIONS'=>'Y'
    ],false,['ID','CODE']);
    while ($section=$sections->Fetch()) {
        $path='/'.$section['CODE'].'/';
        if (!isset($guides[$path]) || !in_array($section['CODE'],APIX_CATALOG_ROOTS,true)) continue;
        $parents[$section['ID']]=$path;
        $tree['roots'][$path]=['title'=>$guides[$path],'children'=>[]];
    }
    $property=CIBlockProperty::GetList([],['IBLOCK_ID'=>$block,'CODE'=>'NAV_ROW'])->Fetch();
    $on=$property ? CIBlockPropertyEnum::GetList([],['PROPERTY_ID'=>$property['ID'],'XML_ID'=>'yes'])->Fetch() : null;
    $rows=CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'],[
        'IBLOCK_ID'=>$block,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y','PERMISSIONS_BY'=>0,'MIN_PERMISSION'=>'R'
    ],false,false,['ID','CODE','NAME','IBLOCK_SECTION_ID','PROPERTY_SHORT_NAME','PROPERTY_NAV_ROW','PROPERTY_RELATED_PAGE']);
    while ($row=$rows->Fetch()) {
        $parent=$parents[$row['IBLOCK_SECTION_ID']] ?? null;
        if (!$parent || !preg_match('/^[a-z0-9-]+$/D',$row['CODE'])) continue;
        $path=$parent.$row['CODE'].'/';
        $id=(int)$row['ID'];
        $label=$row['PROPERTY_SHORT_NAME_VALUE'] ?: $row['NAME'];
        $tree['roots'][$parent]['children'][$path]=$label;
        $tree['pages'][$id]=[
            'url'=>$path,'parent'=>$parent,'label'=>$label,'name'=>$row['NAME'],
            'related'=>(int)($row['PROPERTY_RELATED_PAGE_VALUE'] ?? 0),
            'featured'=>!empty($on['ID']) && (int)($row['PROPERTY_NAV_ROW_ENUM_ID'] ?? 0)===(int)$on['ID']
        ];
        $tree['paths'][$path]=$id;
    }
    return $tree;
}
