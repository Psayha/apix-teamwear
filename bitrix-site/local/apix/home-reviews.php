<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$reviewBlock=(int)\Bitrix\Main\Config\Option::get('main','apix_reviews_id');
if ($APPLICATION->GetShowIncludeAreas() && $reviewBlock && CIBlock::GetPermission($reviewBlock)>='W') {
    apixBlockArea('reviews','Заголовок отзывов','apix_captains');
    apixEditArea('apix_captains','reviews',0,'Добавить отзыв',true);
    echo '<div id="apix_captains" class="apix-editor-note">Отзывы капитанов · добавить или изменить заголовок</div>';
}
$APPLICATION->IncludeComponent('bitrix:news.list','captains',[
    'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>$reviewBlock,'APIX_HEADING'=>apixBlocks()['reviews']['HEADING'] ?? '',
    'NEWS_COUNT'=>100,'SORT_BY1'=>'SORT','SORT_ORDER1'=>'ASC','FIELD_CODE'=>['PREVIEW_TEXT','PREVIEW_PICTURE'],
    'SET_TITLE'=>'N','INCLUDE_IBLOCK_INTO_CHAIN'=>'N','CACHE_TYPE'=>'A','CACHE_GROUPS'=>'Y','DISPLAY_BOTTOM_PAGER'=>'N'
]);
