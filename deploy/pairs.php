<?php
use Bitrix\Main\Config\Option;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
if (Option::get('main','apix_paired_content_v1')==='Y') return;

// Bitrix multiple strings with descriptions are saved one property at a time.
// Preserve editor values, including partially filled lists.
function apixSeedPairs($block,$element,$code,$name,$pairs) {
    $id=apixHomeProperty($block,$code,$name,[
        'PROPERTY_TYPE'=>'S','MULTIPLE'=>'Y','WITH_DESCRIPTION'=>'Y','ROW_COUNT'=>3,'COL_COUNT'=>60,
        'HINT'=>'В описании укажите заголовок, в значении — текст.'
    ]);
    if (!modelContentEmpty($block,$element,$code)) return;
    CIBlockElement::SetPropertyValues($element,$block,$pairs,$id);
    $rows=CIBlockElement::GetProperty($block,$element,['sort'=>'asc','id'=>'asc'],['CODE'=>$code]);
    $saved=0;
    while ($row=$rows->Fetch()) {
        if (trim((string)$row['VALUE'])!=='' && trim((string)$row['DESCRIPTION'])!=='') $saved++;
    }
    if ($saved!==count($pairs)) {
        fwrite(STDERR,"APIX incomplete property $code ($saved)".PHP_EOL);
        throw new RuntimeException('Incomplete multiple property');
    }
}
$staticId=(int)Option::get('main','apix_static_id');
$homeRow=CIBlockElement::GetList([],['IBLOCK_ID'=>$staticId,'=CODE'=>'home'],false,false,['ID'])->Fetch();
if (!$homeRow) throw new RuntimeException('Home page missing');
foreach ([
    'FACTORY_INFO'=>['Производство • Особенности',['Посадка'=>'Размеры игроков и состав комплекта.','Швы'=>'Крой с учётом движений в игре.','Нанесение'=>'Место эмблемы, номера и фамилии.','Дозаказ'=>'Состав партии для новых игроков.']],
    'FABRICS'=>['Производство • Ткани',['Джерси'=>'Для игровых футболок','Микросетка'=>'Для вентиляционных вставок','Софтшелл'=>'Для верхнего слоя','Футер'=>'Для костюмов и худи']],
    'SEWING_SERVICES'=>['Производство • Услуги',['Нанесение на одежду'=>'Эмблемы, игровые номера и фамилии. Обсудим размещение на футболках, худи, ветровках и другой командной одежде.','Производство для брендов'=>'Расскажите о коллекции, составе партии и желаемой дате выпуска. По этим данным обсудим пошив под вашей маркой.']],
] as $code=>[$name,$data]) {
    $pairs=[];
    foreach ($data as $label=>$text) $pairs[]=['VALUE'=>$text,'DESCRIPTION'=>$label];
    apixSeedPairs($staticId,$homeRow['ID'],$code,$name,$pairs);
}
$catalogId=(int)Option::get('main','apix_catalog_id');
$hockey=CIBlockElement::GetList([],['IBLOCK_ID'=>$catalogId,'=CODE'=>'hockey'],false,false,['ID','PREVIEW_PICTURE'])->Fetch();
if ($hockey) {
    if (modelContentEmpty($catalogId,$hockey['ID'],'V2_POINTS') && modelContentEmpty($catalogId,$hockey['ID'],'V2_PHOTO_ID')) {
        CIBlockElement::SetPropertyValuesEx($hockey['ID'],$catalogId,['V2_PHOTO_ID'=>$hockey['PREVIEW_PICTURE']]);
    }
    foreach ([
        'V2_POINTS'=>[
            ['DESCRIPTION'=>'Плечо|42|27','VALUE'=>'Снимайте мерки вместе с защитой. Проверьте ширину плеч и свободу движения, когда руки вытянуты вперёд.'],
            ['DESCRIPTION'=>'Номер|22|41','VALUE'=>'На этом свитере номер повторяется на рукаве. Для команды подготовьте список номеров и отметьте, где их разместить.'],
            ['DESCRIPTION'=>'Эмблема|72|44','VALUE'=>'Прикрепите файл эмблемы и укажите желаемую ширину. На макете проверим её положение на груди.']
        ],
        'V2_COLORS'=>[
            ['DESCRIPTION'=>'Зелёный','VALUE'=>'#115644'],['DESCRIPTION'=>'Синий','VALUE'=>'#214fa4'],
            ['DESCRIPTION'=>'Красный','VALUE'=>'#ac2438'],['DESCRIPTION'=>'Чёрный','VALUE'=>'#242629']
        ]
    ] as $code=>$pairs) {
        apixSeedPairs($catalogId,$hockey['ID'],$code,$code==='V2_POINTS'?'Метки на фото':'Цвета эскиза',$pairs);
    }
}
CIBlock::clearIblockTagCache($staticId);
CIBlock::clearIblockTagCache($catalogId);
Option::set('main','apix_paired_content_v1','Y');
