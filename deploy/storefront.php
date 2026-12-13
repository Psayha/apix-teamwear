<?php
use Bitrix\Main\Config\Option;
if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
if (Option::get('main','apix_storefront_v1')==='Y') return;

$pages=(int)Option::get('main','apix_pages_id');
$static=(int)Option::get('main','apix_static_id');
$requests=(int)Option::get('main','apix_requests_id');
if (!$pages || !$static || !$requests) throw new RuntimeException('APIX blocks missing');
foreach (['EMAIL'=>'Электронная почта','CONSENT_REV'=>'Редакция согласия','CONSENT_AT'=>'Дата и время согласия'] as $key=>$name) {
    apixHomeProperty($requests,$key,$name,['PROPERTY_TYPE'=>'S']);
}
$nav=apixHomeProperty($pages,'NAV_ROW','Показывать в третьем ряду шапки',['PROPERTY_TYPE'=>'L','LIST_TYPE'=>'C','MULTIPLE'=>'N']);
$values=[];
foreach (['yes'=>'Да','no'=>'Нет'] as $key=>$label) {
    $old=CIBlockPropertyEnum::GetList([],['PROPERTY_ID'=>$nav,'XML_ID'=>$key])->Fetch();
    $values[$key]=$old['ID'] ?? (new CIBlockPropertyEnum)->Add(['PROPERTY_ID'=>$nav,'XML_ID'=>$key,'VALUE'=>$label,'DEF'=>$key==='no'?'Y':'N']);
    if (!$values[$key]) throw new RuntimeException('Navigation option failed');
}
$rows=CIBlockElement::GetList([],['IBLOCK_ID'=>$pages],false,false,['ID','CODE','PROPERTY_NAV_ROW']);
while ($row=$rows->Fetch()) {
    if (!empty($row['PROPERTY_NAV_ROW_ENUM_ID'])) continue;
    $on=in_array($row['CODE'],['futbol','voleybol','basketbol','hokkey','kibersport','vetrovki','merch'],true);
    CIBlockElement::SetPropertyValuesEx($row['ID'],$pages,['NAV_ROW'=>$values[$on?'yes':'no']]);
}
$home=CIBlockElement::GetList([],['IBLOCK_ID'=>$static,'=CODE'=>'home'],false,false,['ID'])->Fetch();
if (!$home) throw new RuntimeException('Home page missing');
$fields=[
    'FACTORY_TITLE'=>['Производство • Заголовок','Своё производство в Чебоксарах'],
    'FACTORY_LEAD'=>['Производство • Введение','Командные цвета переходят с макета на ткань. Номера, фамилии и эмблему согласуем до пошива.'],
    'FACTORY_INFO'=>['Производство • Особенности',['Посадка'=>'Размеры игроков и состав комплекта.','Швы'=>'Крой с учётом движений в игре.','Нанесение'=>'Место эмблемы, номера и фамилии.','Дозаказ'=>'Состав партии для новых игроков.']],
    'FABRICS'=>['Производство • Ткани',['Джерси'=>'Для игровых футболок','Микросетка'=>'Для вентиляционных вставок','Софтшелл'=>'Для верхнего слоя','Футер'=>'Для костюмов и худи']],
    'SEWING_SERVICES'=>['Производство • Услуги',['Нанесение на одежду'=>'Эмблемы, игровые номера и фамилии. Обсудим размещение на футболках, худи, ветровках и другой командной одежде.','Производство для брендов'=>'Расскажите о коллекции, составе партии и желаемой дате выпуска. По этим данным обсудим пошив под вашей маркой.']],
    'PLANS_TITLE'=>['Комплекты • Заголовок','Сколько стоит'],
    'PLANS_LEAD'=>['Комплекты • Текст','Рассчитаем стоимость по ткани, нанесению и количеству комплектов.'],
    'CLUB_TITLE'=>['Баннер • Заголовок','Заказываете на весь клуб?'],
    'CLUB_TEXT'=>['Баннер • Текст','Обсудим состав экипировки для каждого возраста и рассчитаем заказ на все команды клуба.'],
    'CLUB_CTA'=>['Баннер • Кнопка','Обсудить заказ клуба'],
    'WORK_ADDRESS'=>['Адрес производства','Чебоксары, проспект Мира, 62г'],
    'MAP_URL'=>['Яндекс Карты • Ссылка или iframe','https://yandex.ru/map-widget/v1/?text='.rawurlencode('Чебоксары, проспект Мира, 62г').'&z=16'],
    'OPERATOR'=>['Оператор • Полное название','ООО «АПИКС» (макет)'],
    'REG_NUMBER'=>['Оператор • Регистрационные данные','ИНН 0000000000, ОГРН 0000000000000 (макет)'],
    'LEGAL_ADDRESS'=>['Оператор • Юридический адрес','г. Чебоксары, ул. Примерная, д. 1 (макет)'],
    'LEGAL_EMAIL'=>['Оператор • Электронная почта','office@example.invalid'],
    'OFFICE_HOURS'=>['Оператор • График','Пн–пт с 9 до 18 часов (макет)'],
    'LEGAL_NOTE'=>['Предупреждение о тестовых данных','Проект для согласования. Реквизиты, график и почта тестовые.']
];
$props=[];
foreach ($fields as $code=>[$name,$value]) {
    $multi=is_array($value);
    apixHomeProperty($static,$code,$name,['PROPERTY_TYPE'=>'S','MULTIPLE'=>$multi?'Y':'N','WITH_DESCRIPTION'=>$multi?'Y':'N',
        'HINT'=>$multi?'В описании укажите заголовок, в значении — текст.':'','COL_COUNT'=>60,'ROW_COUNT'=>$multi || $code==='MAP_URL'?3:1]);
    if (!modelContentEmpty($static,$home['ID'],$code)) continue;
    if ($multi) {
        foreach ($value as $label=>$text) $props[$code][]=['DESCRIPTION'=>$label,'VALUE'=>$text];
    } else $props[$code]=$value;
}
foreach (['FACTORY_PHOTO'=>'Производство • Фото цеха','PRINT_PHOTO'=>'Производство • Фото нанесения','CLUB_PHOTO'=>'Баннер • Фото команды'] as $code=>$name) {
    apixHomeProperty($static,$code,$name,['PROPERTY_TYPE'=>'F','FILE_TYPE'=>'jpg,jpeg,png,webp']);
}
if ($props) CIBlockElement::SetPropertyValuesEx($home['ID'],$static,$props);
$plans=(int)apixHomeBlock('apix_plans','Сколько стоит — комплекты');
apixHomeProperty($plans,'CONTENTS','Состав комплекта',['PROPERTY_TYPE'=>'S','MULTIPLE'=>'Y']);
apixHomeProperty($plans,'PRICE_LABEL','Согласованная цена с единицей измерения',['PROPERTY_TYPE'=>'S']);
foreach ([
    ['training','Тренировка',['Футболка','Шорты','Игровой номер']],
    ['game','Игра',['Игровая форма','Номер и фамилия','Эмблема команды']],
    ['club','Клуб',['Игровой комплект','Тренировочная форма','Одежда для выхода']]
] as $i=>[$code,$name,$list]) {
    if (CIBlockElement::GetList([],['IBLOCK_ID'=>$plans,'=CODE'=>$code],false,false,['ID'])->Fetch()) continue;
    $el=new CIBlockElement;
    if (!$el->Add(['IBLOCK_ID'=>$plans,'ACTIVE'=>'Y','SORT'=>100+$i*10,'NAME'=>$name,'CODE'=>$code,'PROPERTY_VALUES'=>['CONTENTS'=>$list]])) throw new RuntimeException($el->LAST_ERROR);
}
foreach (require __DIR__.'/documents.php' as $code=>[$name,$body]) {
    if (CIBlockElement::GetList([],['IBLOCK_ID'=>$static,'=CODE'=>$code],false,false,['ID'])->Fetch()) continue;
    $el=new CIBlockElement;
    if (!$el->Add(['IBLOCK_ID'=>$static,'ACTIVE'=>'Y','CODE'=>$code,'NAME'=>$name,'DETAIL_TEXT_TYPE'=>'text','DETAIL_TEXT'=>$body])) throw new RuntimeException($el->LAST_ERROR);
}
foreach ([$static,$pages,$plans] as $block) CIBlock::clearIblockTagCache($block);
Option::set('main','apix_storefront_v1','Y');
