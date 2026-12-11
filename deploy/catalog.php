<?php
if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
$catalog=(int)\Bitrix\Main\Config\Option::get('main','apix_catalog_id');
if (\Bitrix\Main\Config\Option::get('main','apix_catalog_structure') !== '1') {
    $entity='IBLOCK_'.$catalog.'_SECTION';
    if (!CUserTypeEntity::GetList([],['ENTITY_ID'=>$entity,'FIELD_NAME'=>'UF_APIX_SPORT'])->Fetch()) {
        $field=new CUserTypeEntity;
        if (!$field->Add(['ENTITY_ID'=>$entity,'FIELD_NAME'=>'UF_APIX_SPORT','USER_TYPE_ID'=>'string','EDIT_FORM_LABEL'=>['ru'=>'Вид спорта']])) throw new RuntimeException('Section field failed');
    }
    $links=['vetrovki'=>['jacket'],'kurtki'=>['jacket'],'longslivy'=>['hood'],'futbolki'=>['football','basket','volley','keeper'],'tolstovki'=>['suit'],'merch'=>['hood']];
    foreach (json_decode(file_get_contents(__DIR__.'/categories.json'),true,512,JSON_THROW_ON_ERROR) as $pos=>$entry) {
        $row=CIBlockSection::GetList([],['IBLOCK_ID'=>$catalog,'CODE'=>$entry['code']],false,['ID'])->Fetch();
        $api=new CIBlockSection;
        $id=$row?$row['ID']:$api->Add(['IBLOCK_ID'=>$catalog,'NAME'=>$entry['title'],'CODE'=>$entry['code'],'SORT'=>100+$pos*10,'UF_APIX_SPORT'=>$entry['sport']??'','DESCRIPTION'=>$entry['title'].' для команды. Обсудим состав партии, клубные цвета и размещение эмблемы.']);
        if (!$id) throw new RuntimeException($api->LAST_ERROR);
        foreach ($links[$entry['code']]??[] as $code) {
            $el=CIBlockElement::GetList([],['IBLOCK_ID'=>$catalog,'=CODE'=>$code],false,false,['ID'])->Fetch();
            if (!$el) continue;
            $ids=[$id];
            $groups=CIBlockElement::GetElementGroups($el['ID'],true,['ID']);
            while ($g=$groups->Fetch()) $ids[]=$g['ID'];
            CIBlockElement::SetElementSection($el['ID'],array_unique($ids));
        }
    }
    foreach (json_decode(file_get_contents(__DIR__.'/nav-migration.json'),true,512,JSON_THROW_ON_ERROR) as $key=>$pairs) {
        $path=$_SERVER['DOCUMENT_ROOT'].'/include/apix/'.$key.'.php';
        $original=file_get_contents($path);
        $updated=strtr($original,$pairs);
        if ($updated!==$original && file_put_contents($path,$updated,LOCK_EX)===false) throw new RuntimeException('Navigation update failed');
    }
    \Bitrix\Main\Config\Option::set('main','apix_catalog_structure','1');
}
foreach (['product','catalog','cases'] as $kind) {
    \Bitrix\Main\UrlRewriter::add('s1',['CONDITION'=>'#^/'.$kind.'/[a-z0-9-]+/#','PATH'=>'/'.$kind.'/index.php','RULE'=>'','ID'=>'apix:'.$kind,'SORT'=>1]);
}
CIBlock::clearIblockTagCache($catalog);
CIBlock::clearIblockTagCache((int)\Bitrix\Main\Config\Option::get('main','apix_cases_id'));
