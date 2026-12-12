<?php
use Bitrix\Main\Config\Option;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
if (Option::get('main','apix_collection_v2') === 'Y') return;

$blocks = [];
foreach (['catalog'=>'pages','product'=>'catalog','cases'=>'cases','static'=>'static'] as $route=>$key) {
    $blocks[$route] = (int)Option::get('main','apix_'.$key.'_id');
    if (!$blocks[$route]) throw new RuntimeException('Missing block '.$key);
    foreach (['HEADLINE'=>'Title страницы','QUESTION'=>'Вопрос клиента','ANSWER'=>'Краткий ответ','RELATED'=>'Ссылка по теме','ACTION_TEXT'=>'Текст кнопки'] as $code=>$name) {
        apixHomeProperty($blocks[$route], 'V2_'.$code, 'Вторая версия · '.$name, [
            'PROPERTY_TYPE'=>'S', 'ROW_COUNT'=>$code==='ANSWER'?4:1, 'COL_COUNT'=>60
        ]);
    }
}
foreach (['FIT'=>'Посадка','FABRIC'=>'Ткань','PRINT'=>'Нанесение','COMPOSITION'=>'Комплектация','REORDER'=>'Дозаказ','MEASURE'=>'Как снять мерки'] as $code=>$name) {
    apixHomeProperty($blocks['product'],'V2_'.$code,$name,['PROPERTY_TYPE'=>'S','ROW_COUNT'=>2]);
}
foreach (['PRIMARY_PAGE'=>['catalog','Основная категория'],'WORK'=>['cases','Работа по модели']] as $code=>[$type,$name]) {
    apixHomeProperty($blocks['product'],'V2_'.$code,$name,['PROPERTY_TYPE'=>'E','LINK_IBLOCK_ID'=>$blocks[$type],'USER_TYPE'=>CIBlockPropertyElementList::USER_TYPE]);
}
foreach (['COLOR'=>'Клубный цвет','SAMPLE_NUMBER'=>'Номер для эскиза','CATEGORY_ID'=>'ID направления'] as $code=>$name) {
    apixHomeProperty((int)Option::get('main','apix_requests_id'),$code,$name,['PROPERTY_TYPE'=>'S']);
}
$ids = [];
$entries = json_decode(file_get_contents(__DIR__.'/collection.json'), true, 512, JSON_THROW_ON_ERROR);
foreach ($entries as $route=>$values) {
    $parts=explode('/',$route);
    $block=$blocks[isset($parts[1])?$parts[0]:'static'];
    $row=CIBlockElement::GetList([],['IBLOCK_ID'=>$block,'=CODE'=>end($parts)],false,false,['ID'])->Fetch();
    if (!$row) continue;
    $ids[$route]=(int)$row['ID'];
    $props=[];
    foreach ($values as $code=>$value) $props['V2_'.$code]=$value;
    CIBlockElement::SetPropertyValuesEx($row['ID'],$block,$props);
}
foreach (['hockey'=>['hokkey','ice'],'basket'=>['basketbol','court'],'football'=>['futbol','club'],'keeper'=>['futbol'],'volley'=>['voleybol'],'jacket'=>['kurtki'],'hood'=>['longslivy'],'suit'=>['merch']] as $code=>$links) {
    if (empty($ids['product/'.$code])) continue;
    $props=['V2_PRIMARY_PAGE'=>$ids['catalog/'.$links[0]] ?? false];
    if (isset($links[1])) $props['V2_WORK']=$ids['cases/'.$links[1]] ?? false;
    CIBlockElement::SetPropertyValuesEx($ids['product/'.$code],$blocks['product'],$props);
}
apixHomeProperty($blocks['product'],'V2_FAQ','Вопросы второй версии',['PROPERTY_TYPE'=>'S','MULTIPLE'=>'Y','WITH_DESCRIPTION'=>'Y','ROW_COUNT'=>3,'HINT'=>'Описание — вопрос, значение — ответ.']);
$hockeyId=$ids['product/hockey'] ?? 0;
if ($hockeyId && !CIBlockElement::GetProperty($blocks['product'],$hockeyId,[],['CODE'=>'V2_FAQ','EMPTY'=>'N'])->Fetch()) {
    CIBlockElement::SetPropertyValuesEx($hockeyId,$blocks['product'],['V2_FAQ'=>[
        ['DESCRIPTION'=>'Как подобрать размер под защиту?', 'VALUE'=>'Наденьте игровую защиту. Сравните ширину плеч и длину рукава с удобным свитером. Согласуйте с менеджером, где снять мерки для этой модели.'],
        ['DESCRIPTION'=>'Можно ли повторить прошлый дизайн?', 'VALUE'=>'Пришлите фото спереди и со спины, количество новых игроков и нужную дату. Перед дозаказом уточним доступность ткани и возможность повторить рисунок.'],
        ['DESCRIPTION'=>'Как обсудить пошив образца?', 'VALUE'=>'В комментарии укажите размер и что нужно проверить на образце. Менеджер уточнит стоимость и срок до запуска партии.'],
        ['DESCRIPTION'=>'Успеем ли к турниру?', 'VALUE'=>'Укажите день, когда свитеры должны быть у команды, и город. При расчёте срока учтём согласование макета, пошив и доставку.']
    ]]);
}
foreach ($blocks as $block) CIBlock::clearIblockTagCache($block);
Option::set('main','apix_collection_v2','Y');
