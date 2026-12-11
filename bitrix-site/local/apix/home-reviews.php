<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$APPLICATION->IncludeComponent('bitrix:news.list','captains',[
    'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>\Bitrix\Main\Config\Option::get('main','apix_reviews_id'),
    'NEWS_COUNT'=>100,'SORT_BY1'=>'SORT','SORT_ORDER1'=>'ASC','FIELD_CODE'=>['PREVIEW_TEXT','PREVIEW_PICTURE'],
    'SET_TITLE'=>'N','INCLUDE_IBLOCK_INTO_CHAIN'=>'N','CACHE_TYPE'=>'A','CACHE_GROUPS'=>'Y','DISPLAY_BOTTOM_PAGER'=>'N'
]);
