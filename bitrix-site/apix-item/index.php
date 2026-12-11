<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';
use Bitrix\Main\Config\Option;
$id = (int)($_GET['id'] ?? 0);
$blocks = [(int)Option::get('main','apix_catalog_id'), (int)Option::get('main','apix_cases_id')];
\Bitrix\Main\Loader::includeModule('iblock');
$item = $id > 0 ? CIBlockElement::GetList([], ['ID'=>$id, 'IBLOCK_ID'=>$blocks, 'ACTIVE'=>'Y', 'ACTIVE_DATE'=>'Y', 'CHECK_PERMISSIONS'=>'Y'], false, false, ['ID','IBLOCK_ID'])->Fetch() : false;
if ($item) {
    $APPLICATION->IncludeComponent('bitrix:news.detail','apix',[
        'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>$item['IBLOCK_ID'],'ELEMENT_ID'=>$id,
        'FIELD_CODE'=>['DETAIL_PICTURE','PREVIEW_PICTURE','DETAIL_TEXT'], 'PROPERTY_CODE'=>['SPORT','CAPTION'],
        'SET_TITLE'=>'Y','CACHE_TYPE'=>'A','CACHE_TIME'=>3600,'CACHE_GROUPS'=>'Y'
    ]);
} else {
    CHTTP::SetStatus('404 Not Found');
    $APPLICATION->SetTitle('Страница не найдена');
    echo '<h1>Страница не найдена</h1><a href="/#catalog">В каталог</a>';
}
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
