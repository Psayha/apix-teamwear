<?php
use Bitrix\Main\Config\Option;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

// Only published APIX destinations may appear in menus or the public sitemap.
function apixGuideLinks(): array {
    static $links;
    if (isset($links)) return $links;
    $links=[];
    $block=(int)Option::get('main','apix_static_id');
    if (!$block) return [];
    $codes=['teamwear','sewing','printing','sizes','blog'];
    $rows=CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'],[
        'IBLOCK_ID'=>$block, 'CODE'=>$codes, 'ACTIVE'=>'Y', 'ACTIVE_DATE'=>'Y',
        'CHECK_PERMISSIONS'=>'Y', 'PERMISSIONS_BY'=>0, 'MIN_PERMISSION'=>'R'
    ],false,false,['NAME','CODE']);
    while ($row=$rows->Fetch()) {
        if (in_array($row['CODE'],$codes,true)) $links['/'.$row['CODE'].'/']=$row['NAME'];
    }
    return $links;
}
