<?php
use Bitrix\Main\Config\Option;
if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
if (Option::get('main','apix_home_editor_v1')==='Y') return;

$blocks=apixHomeBlock('apix_blocks','Главная — блоки');
$fields=['HEADING'=>'Заголовок или подпись','COPY'=>'Текст','CTA'=>'Кнопка','SECONDARY'=>'Дополнительная подпись','SLOGAN'=>'Слоган • каждая строка отдельно, вторая выделена цветом'];
foreach ($fields as $key=>$name) {
    apixHomeProperty($blocks,$key,$name,['PROPERTY_TYPE'=>'S','COL_COUNT'=>60,
        'ROW_COUNT'=>in_array($key,['SLOGAN','COPY','HEADING'],true)?3:1]);
}
$defaults=require $_SERVER['DOCUMENT_ROOT'].'/local/apix/block-defaults.php';
$sort=0;
foreach ($defaults as $code=>$row) {
    $sort+=10;
    if (CIBlockElement::GetList([],['IBLOCK_ID'=>$blocks,'=CODE'=>$code],false,false,['ID'])->Fetch()) continue;
    $name=array_shift($row);
    $values=array_combine(array_keys($fields),array_pad($row,count($fields),''));
    $api=new CIBlockElement;
    if (!$api->Add(['IBLOCK_ID'=>$blocks,'CODE'=>$code,'NAME'=>$name,'SORT'=>$sort,'ACTIVE'=>'Y',
        'PROPERTY_VALUES'=>$values])) throw new RuntimeException($api->LAST_ERROR);
}
$staticId=(int)Option::get('main','apix_static_id');
$homeRow=CIBlockElement::GetList([],['IBLOCK_ID'=>$staticId,'=CODE'=>'home'],false,false,['ID'])->Fetch();
if (!$homeRow) throw new RuntimeException('Home page missing');
$values=[];
foreach (['PUBLIC_PHONE'=>['Телефон цеха','+7 (937) 388-89-33'],'VK_LINK'=>['ВКонтакте • ссылка','https://vk.ru/apix21']] as $key=>[$name,$value]) {
    apixHomeProperty($staticId,$key,$name,['PROPERTY_TYPE'=>'S','COL_COUNT'=>50]);
    if (modelContentEmpty($staticId,$homeRow['ID'],$key)) $values[$key]=$value;
}
apixHomeProperty($staticId,'SITE_LOGO','Логотип сайта',['PROPERTY_TYPE'=>'F','FILE_TYPE'=>'jpg,jpeg,png,webp']);
if ($values) CIBlockElement::SetPropertyValuesEx($homeRow['ID'],$staticId,$values);
$navProp=apixHomeProperty($staticId,'INFO_LINKS','Меню • шапка и подвал',[
    'PROPERTY_TYPE'=>'S','MULTIPLE'=>'Y','WITH_DESCRIPTION'=>'Y','COL_COUNT'=>40,
    'HINT'=>'Значение — путь от корня сайта, описание — название ссылки.'
]);
if (modelContentEmpty($staticId,$homeRow['ID'],'INFO_LINKS')) {
    $navValues=[];
    foreach (['/production/'=>'Производство','/cases/'=>'Наши работы','/prices/'=>'Стоимость','/#work'=>'Как заказать','/contacts/'=>'Контакты'] as $url=>$name) {
        $navValues[]=['VALUE'=>$url,'DESCRIPTION'=>$name];
    }
    CIBlockElement::SetPropertyValues($homeRow['ID'],$staticId,$navValues,$navProp);
}
$property=CIBlockProperty::GetList([],['IBLOCK_ID'=>$staticId,'CODE'=>'LEGAL_ADDRESS'])->Fetch();
if ($property && $property['NAME']==='Оператор • Юридический адрес') {
    $api=new CIBlockProperty;
    if (!$api->Update($property['ID'],['NAME'=>'Оператор • Адрес для публикации'])) throw new RuntimeException($api->LAST_ERROR);
}
// The operator supplied a postal address only. Preserve edited documents.
$originals=['privacy'=>'b83d90e4687e22cf09bf89aaa987bf92f16b7b35939866789d3171ad01933017','consent'=>'eaa6c68c03444ba300e5349d5632fd8131e056e190ee5568632575305a073baf'];
$documents=require __DIR__.'/documents.php';
foreach ($originals as $code=>$hash) {
    $record=CIBlockElement::GetList([],['IBLOCK_ID'=>$staticId,'=CODE'=>$code],false,false,['ID','DETAIL_TEXT'])->Fetch();
    if (!$record || hash('sha256',str_replace("\r\n","\n",$record['DETAIL_TEXT']))!==$hash) continue;
    $api=new CIBlockElement;
    if (!$api->Update($record['ID'],['DETAIL_TEXT'=>$documents[$code][1],'DETAIL_TEXT_TYPE'=>'text'])) throw new RuntimeException($api->LAST_ERROR);
}
// Do not replace a file changed by an editor on the server.
$formPath='/include/apix/order-preview.php';
$liveForm=$_SERVER['DOCUMENT_ROOT'].$formPath;
if (hash_file('sha256',$liveForm)==='90d8d06cbebc00ac2a7099d33d8bfb5cb801369e616db7240f45da718abf38c0') {
    $template=file_get_contents(__DIR__.'/../bitrix-site'.$formPath);
    if (!$template || file_put_contents($liveForm,$template,LOCK_EX)!==strlen($template)) {
        throw new RuntimeException('Unable to update quote form');
    }
}
foreach ([$blocks,$staticId] as $id) CIBlock::clearIblockTagCache($id);
Option::set('main','apix_home_editor_v1','Y');
