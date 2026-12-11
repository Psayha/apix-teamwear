<?php
if (PHP_SAPI !== 'cli') { exit(1); }
$_SERVER['DOCUMENT_ROOT'] = realpath($argv[1]);
$_SERVER['HTTP_HOST'] = 'apixsport.ru';
define('NO_KEEP_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
if (!Loader::includeModule('iblock')) { throw new RuntimeException('Missing iblock'); }
$site = CSite::GetByID('s1')->Fetch();
if (!$site) { throw new RuntimeException('Site s1 missing'); }
if (!CIBlockType::GetByID('apix')->Fetch()) {
    $type = new CIBlockType;
    if (!$type->Add(['ID'=>'apix','SECTIONS'=>'Y','LANG'=>['ru'=>['NAME'=>'APIX','ELEMENT_NAME'=>'Изделия'],'en'=>['NAME'=>'APIX']]])) { throw new RuntimeException($type->LAST_ERROR); }
}
$data=json_decode(file_get_contents(__DIR__.'/items.json'),true,512,JSON_THROW_ON_ERROR);
foreach (['catalog'=>'Экипировка APIX','cases'=>'Работы APIX','requests'=>'Заявки APIX'] as $kind=>$name) {
    $code='apix_'.$kind;
    $block=CIBlock::GetList([],['TYPE'=>'apix','CODE'=>$code,'CHECK_PERMISSIONS'=>'N'])->Fetch();
    $ib=new CIBlock;
    $id=$block ? (int)$block['ID'] : $ib->Add(['ACTIVE'=>'Y','NAME'=>$name,'CODE'=>$code,'IBLOCK_TYPE_ID'=>'apix','SITE_ID'=>['s1'],'GROUP_ID'=>[1=>'X',2=>$kind==='requests'?'D':'R']]);
    if (!$id) { throw new RuntimeException($ib->LAST_ERROR); }
    Option::set('main',$code.'_id',(string)$id);
    $fields=$kind==='requests'?['PHONE'=>'Телефон','SPORT'=>'Вид спорта','QUANTITY'=>'Количество','LOGO'=>'Приватная ссылка на логотип','CONSENT'=>'Согласие']:['SPORT'=>'Вид спорта','CAPTION'=>'Подпись фото'];
    foreach ($fields as $key=>$label) {
        if (CIBlockProperty::GetList([],['IBLOCK_ID'=>$id,'CODE'=>$key])->Fetch()) { continue; }
        $prop=new CIBlockProperty;
        if (!$prop->Add(['IBLOCK_ID'=>$id,'CODE'=>$key,'NAME'=>$label,'PROPERTY_TYPE'=>'S','MULTIPLE'=>$key==='SPORT' && $kind!=='requests'?'Y':'N','ACTIVE'=>'Y'])) { throw new RuntimeException($prop->LAST_ERROR); }
    }
    if (Option::get('main',$code.'_seeded') === 'Y') { continue; }
    foreach ($data[$kind] ?? [] as $i=>$row) {
        if (CIBlockElement::GetList([],['IBLOCK_ID'=>$id,'=XML_ID'=>$code.'_'.$row['code']],false,false,['ID'])->Fetch()) { continue; }
        $el=new CIBlockElement;
        $fields=['IBLOCK_ID'=>$id,'NAME'=>$row['name'],'CODE'=>$row['code'],'XML_ID'=>$code.'_'.$row['code'],'ACTIVE'=>'Y','SORT'=>100+$i*10,'PROPERTY_VALUES'=>['SPORT'=>[$row['sport']],'CAPTION'=>$row['label']]];
        foreach (['PREVIEW_PICTURE'=>'picture','DETAIL_PICTURE'=>'second'] as $field=>$key) {
            $fields[$field]=CFile::MakeFileArray($_SERVER['DOCUMENT_ROOT'].$row[$key]);
        }
        if (!$el->Add($fields)) { throw new RuntimeException($el->LAST_ERROR); }
    }
    Option::set('main',$code.'_seeded','Y');
}
require __DIR__.'/catalog.php';
if (($argv[2] ?? '') === 'activate') {
    $templates = [];
    $list = CSite::GetTemplateList('s1');
    while ($row = $list->Fetch()) {
        if ($row['TEMPLATE'] !== 'apix') { $templates[] = ['TEMPLATE'=>$row['TEMPLATE'],'SORT'=>max(10,(int)$row['SORT']),'CONDITION'=>$row['CONDITION']]; }
    }
    array_unshift($templates,['TEMPLATE'=>'apix','SORT'=>1,'CONDITION'=>'preg_match("~^/(?:$|(?:catalog|cases|contacts|prices|production|product)(?:/|$))~", parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH))']);
    $siteApi=new CSite;
    if (!$siteApi->Update('s1',['TEMPLATE'=>$templates])) { throw new RuntimeException($siteApi->LAST_ERROR); }
}
