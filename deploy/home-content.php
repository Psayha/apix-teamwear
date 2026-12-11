<?php
use Bitrix\Main\Config\Option;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
if (Option::get('main','apix_home_content_v1') === 'Y') return;

function apixHomeBlock($code, $name) {
    $row = CIBlock::GetList([], ['TYPE'=>'apix','CODE'=>$code,'CHECK_PERMISSIONS'=>'N'])->Fetch();
    $api = new CIBlock;
    $id = $row['ID'] ?? $api->Add(['IBLOCK_TYPE_ID'=>'apix','CODE'=>$code,'NAME'=>$name,'ACTIVE'=>'Y',
        'SITE_ID'=>['s1'],'GROUP_ID'=>[1=>'X',2=>'R']]);
    if (!$id) throw new RuntimeException($api->LAST_ERROR);
    Option::set('main',$code.'_id',(string)$id);
    return $id;
}
function apixHomeProperty($block, $code, $name, $fields) {
    $row = CIBlockProperty::GetList([], ['IBLOCK_ID'=>$block,'CODE'=>$code])->Fetch();
    if ($row) return $row['ID'];
    $api = new CIBlockProperty;
    $id = $api->Add(['IBLOCK_ID'=>$block,'CODE'=>$code,'NAME'=>$name,'ACTIVE'=>'Y']+$fields);
    if (!$id) throw new RuntimeException($api->LAST_ERROR);
    return $id;
}

$staticId = apixHomeBlock('apix_static','Статичные страницы');
apixHomeBlock('apix_reviews','Отзывы капитанов');
$pagesId = (int)Option::get('main','apix_pages_id');
foreach ([$staticId,$pagesId,Option::get('main','apix_catalog_id'),Option::get('main','apix_cases_id')] as $block) {
    apixHomeProperty($block,'FAQ','Вопросы и ответы',['PROPERTY_TYPE'=>'S','MULTIPLE'=>'Y','MULTIPLE_CNT'=>1,
        'ROW_COUNT'=>3,'WITH_DESCRIPTION'=>'Y','HINT'=>'В поле значения введите ответ, в описании — вопрос. Каждая строка — отдельная пара.']);
}
apixHomeProperty($pagesId,'SHORT_NAME','Название на главной',['PROPERTY_TYPE'=>'S']);
$placement = apixHomeProperty($pagesId,'HOME_BLOCKS','Блоки главной страницы',['PROPERTY_TYPE'=>'L','MULTIPLE'=>'Y','LIST_TYPE'=>'C']);
$places = [];
foreach (['sport'=>'Форма по видам спорта','clothes'=>'Пошив спортивной одежды','directions'=>'Все направления пошива'] as $key=>$name) {
    $row=CIBlockPropertyEnum::GetList([],['PROPERTY_ID'=>$placement,'XML_ID'=>$key])->Fetch();
    $places[$key]=$row['ID'] ?? (new CIBlockPropertyEnum)->Add(['PROPERTY_ID'=>$placement,'XML_ID'=>$key,'VALUE'=>$name]);
    if (!$places[$key]) throw new RuntimeException('Cannot initialize homepage placement');
}
$images=['futbol'=>'football','voleybol'=>'volleyball','basketbol'=>'basketball','hokkey'=>'hockey'];
foreach (json_decode(file_get_contents(__DIR__.'/categories.json'),true,512,JSON_THROW_ON_ERROR) as $entry) {
    $page=CIBlockElement::GetList([],['IBLOCK_ID'=>$pagesId,'=CODE'=>$entry['code']],false,false,['ID','PREVIEW_PICTURE'])->Fetch();
    if (!$page) continue;
    $groups=isset($entry['sport'])?['sport','clothes']:['directions'];
    CIBlockElement::SetPropertyValuesEx($page['ID'],$pagesId,['SHORT_NAME'=>$entry['name'],'HOME_BLOCKS'=>array_map(fn($k)=>$places[$k],$groups)]);
    if (!$page['PREVIEW_PICTURE'] && isset($images[$entry['code']])) {
        $api=new CIBlockElement;
        $file=CFile::MakeFileArray($_SERVER['DOCUMENT_ROOT'].'/local/templates/apix/assets/team-wall/'.$images[$entry['code']].'.webp');
        if (!$api->Update($page['ID'],['PREVIEW_PICTURE'=>$file])) throw new RuntimeException($api->LAST_ERROR);
    }
}
foreach (['home'=>'Главная','catalog'=>'Каталог','cases'=>'Кейсы','production'=>'Производство','prices'=>'Стоимость','contacts'=>'Контакты'] as $code=>$name) {
    $row=CIBlockElement::GetList([],['IBLOCK_ID'=>$staticId,'=CODE'=>$code],false,false,['ID'])->Fetch();
    if ($row) continue;
    $props=[];
    if ($code==='home') {
        $markup=file_get_contents($_SERVER['DOCUMENT_ROOT'].'/include/apix/faq.php');
        preg_match_all('~<details[^>]*>\s*<summary>(.*?)</summary>\s*<p>(.*?)</p>\s*</details>~si',$markup,$matches,PREG_SET_ORDER);
        foreach ($matches as $pair) $props['FAQ'][]=['VALUE'=>html_entity_decode(strip_tags($pair[2])),'DESCRIPTION'=>html_entity_decode(strip_tags($pair[1]))];
    }
    $api=new CIBlockElement;
    if (!$api->Add(['IBLOCK_ID'=>$staticId,'CODE'=>$code,'NAME'=>$name,'ACTIVE'=>'Y','PROPERTY_VALUES'=>$props])) throw new RuntimeException($api->LAST_ERROR);
}
CIBlock::clearIblockTagCache($pagesId);
Option::set('main','apix_home_content_v1','Y');
