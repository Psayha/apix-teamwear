<?php
use Bitrix\Main\Config\Option;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
if (Option::get('main','apix_plans_label_v1')==='Y') return;

$staticId=(int)Option::get('main','apix_static_id');
$homeRow=CIBlockElement::GetList([],['IBLOCK_ID'=>$staticId,'=CODE'=>'home'],false,false,['ID'])->Fetch();
if (!$homeRow) throw new RuntimeException('Home page missing');
$homeId=(int)$homeRow['ID'];
$readValues=static function ($code) use ($staticId,$homeId) {
    $rows=CIBlockElement::GetProperty($staticId,$homeId,['sort'=>'asc','id'=>'asc'],['CODE'=>$code]);
    $values=[];
    while ($row=$rows->Fetch()) {
        $values[]=['VALUE'=>$row['VALUE'],'DESCRIPTION'=>$row['DESCRIPTION'] ?? ''];
    }
    return $values;
};
$label='Комплекты и расчёт';
if (($readValues('PLANS_TITLE')[0]['VALUE'] ?? '')==='Сколько стоит') {
    CIBlockElement::SetPropertyValuesEx($homeId,$staticId,['PLANS_TITLE'=>$label]);
    if (($readValues('PLANS_TITLE')[0]['VALUE'] ?? '')!==$label) throw new RuntimeException('Plans title not saved');
}
// Only migrate the original menu. Leave reordered or edited navigation intact.
$links=$readValues('INFO_LINKS');
if (array_column($links,'VALUE')===['/production/','/cases/','/prices/','/#work','/contacts/']
    && array_column($links,'DESCRIPTION')===['Производство','Наши работы','Стоимость','Как заказать','Контакты']) {
    $links[2]['DESCRIPTION']=$label;
    CIBlockElement::SetPropertyValues($homeId,$staticId,$links,'INFO_LINKS');
    if ($readValues('INFO_LINKS')!==$links) throw new RuntimeException('Menu not saved');
}
CIBlock::clearIblockTagCache($staticId);
Option::set('main','apix_plans_label_v1','Y');
