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
    $fields=$kind==='requests'?['PHONE'=>'Телефон','SPORT'=>'Вид спорта','QUANTITY'=>'Количество','LOGO'=>'Приватная ссылка на логотип','CONSENT'=>'Согласие','CITY'=>'Город доставки','DEADLINE'=>'Дата готовности','SUBJECT'=>'Изделие, комплект или работа','REFERENCE'=>'Идентификатор','SOURCE'=>'Источник кнопки','PAGE'=>'Страница обращения']:['SPORT'=>'Вид спорта','CAPTION'=>'Подпись фото'];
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
require __DIR__.'/catalog-pages.php';
require __DIR__.'/home-content.php';
require __DIR__.'/collection.php';
require __DIR__.'/model-content.php';
require __DIR__.'/storefront.php';
require __DIR__.'/pairs.php';
require __DIR__.'/home-editor.php';
require __DIR__.'/plans-label.php';
if (Option::get('main', 'apix_page_picker_v1') !== 'Y') {
    $catalogId = (int)Option::get('main', 'apix_catalog_id');
    $property = CIBlockProperty::GetList([], ['IBLOCK_ID'=>$catalogId, 'CODE'=>'PAGES'])->Fetch();
    if (!$property || $property['PROPERTY_TYPE'] !== 'E' || $property['MULTIPLE'] !== 'Y'
        || (int)$property['LINK_IBLOCK_ID'] !== (int)Option::get('main','apix_pages_id')) {
        throw new RuntimeException('Unexpected catalog pages property');
    }
    $propertyApi = new CIBlockProperty;
    if (!$propertyApi->Update($property['ID'], [
        'PROPERTY_TYPE'=>'E', 'USER_TYPE'=>CIBlockPropertyElementList::USER_TYPE,
        'MULTIPLE'=>'Y', 'LINK_IBLOCK_ID'=>$property['LINK_IBLOCK_ID'],
        'USER_TYPE_SETTINGS'=>['size'=>1, 'group'=>'N']
    ])) throw new RuntimeException($propertyApi->LAST_ERROR);
    Option::set('main', 'apix_page_picker_v1', 'Y');
}
if (Option::get('main', 'apix_removed_demo_types_v1') !== 'Y') {
    foreach (['products'=>'Товары и услуги', 'vacancies'=>'Вакансии'] as $typeId=>$label) {
        if (!CIBlockType::GetByID($typeId)->Fetch()) continue;
        $type = CIBlockType::GetByIDLang($typeId, 'ru');
        if ($type['NAME'] !== $label || !CIBlockType::Delete($typeId)
            || CIBlockType::GetByID($typeId)->Fetch()) {
            throw new RuntimeException('Unable to remove demo type '.$typeId);
        }
    }
    Option::set('main', 'apix_removed_demo_types_v1', 'Y');
}

// Update the original buttons only when their editable fragment still matches.
$heroFile = $_SERVER['DOCUMENT_ROOT'].'/include/apix/hero.php';
$hero = file_get_contents($heroFile);
$oldActions = '<div class="actions"><a class="btn" href="/catalog/">Смотреть каталог <span class="arr">→</span></a><a class="ul" href="/cases/">Форма в игре</a></div>';
$newActions = '<div class="actions"><a class="btn" href="/#contact">Узнать цену и срок</a><a class="ul" href="/catalog/">Смотреть каталог</a></div>';
if (strpos($hero, $oldActions) !== false && file_put_contents($heroFile, str_replace($oldActions, $newActions, $hero), LOCK_EX) === false) {
    throw new RuntimeException('Unable to update hero buttons');
}

if (($argv[2] ?? '') === 'activate') {
    $templates = [['TEMPLATE'=>'apix','SORT'=>1,'CONDITION'=>'']];
    $siteApi=new CSite;
    if (!$siteApi->Update('s1',['TEMPLATE'=>$templates])) { throw new RuntimeException($siteApi->LAST_ERROR); }
}
