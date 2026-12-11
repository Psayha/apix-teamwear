<?php
use Bitrix\Main\Config\Option;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
if (Option::get('main', 'apix_pages_migrated') === 'Y') return;

$catalogId = (int)Option::get('main', 'apix_catalog_id');
$definitions = json_decode(file_get_contents(__DIR__.'/categories.json'), true, 512, JSON_THROW_ON_ERROR);
$connection = \Bitrix\Main\Application::getConnection();
$connection->startTransaction();
try {
    $iblock = new CIBlock;
    $pages = CIBlock::GetList([], ['TYPE'=>'apix', 'CODE'=>'apix_pages', 'CHECK_PERMISSIONS'=>'N'])->Fetch();
    $pagesId = $pages['ID'] ?? $iblock->Add([
        'NAME'=>'Страницы каталога', 'CODE'=>'apix_pages', 'IBLOCK_TYPE_ID'=>'apix', 'SITE_ID'=>['s1'],
        'ACTIVE'=>'Y', 'GROUP_ID'=>[1=>'X', 2=>'R'], 'DETAIL_PAGE_URL'=>'/catalog/#ELEMENT_CODE#/',
        'ELEMENT_NAME'=>'Страница', 'ELEMENTS_NAME'=>'Страницы', 'ELEMENT_ADD'=>'Добавить страницу',
        'FIELDS'=>['CODE'=>['IS_REQUIRED'=>'Y','DEFAULT_VALUE'=>['UNIQUE'=>'Y','TRANSLITERATION'=>'Y','TRANS_CASE'=>'L','TRANS_SPACE'=>'-','TRANS_OTHER'=>'-']]]
    ]);
    if (!$pagesId) throw new RuntimeException($iblock->LAST_ERROR);
    $property = new CIBlockProperty;
    foreach ([
        ['IBLOCK_ID'=>$catalogId,'CODE'=>'PAGES','NAME'=>'Показывать на страницах','PROPERTY_TYPE'=>'E','MULTIPLE'=>'Y','USER_TYPE'=>'EAutocomplete','LINK_IBLOCK_ID'=>$pagesId],
        ['IBLOCK_ID'=>$pagesId,'CODE'=>'SPORT_PAGE','NAME'=>'Страница вида спорта','PROPERTY_TYPE'=>'S','HINT'=>'Введите название вида спорта для группы «Виды спорта».']
    ] as $fields) {
        if (!CIBlockProperty::GetList([], ['IBLOCK_ID'=>$fields['IBLOCK_ID'],'CODE'=>$fields['CODE']])->Fetch()
            && !$property->Add($fields)) throw new RuntimeException($property->LAST_ERROR);
    }
    $sectionApi = new CIBlockSection;
    $obsolete = [];
    $assignments = [];
    foreach ($definitions as $pos=>$entry) {
        $section = CIBlockSection::GetList([], ['IBLOCK_ID'=>$catalogId,'=CODE'=>$entry['code']], false, ['ID','NAME','DESCRIPTION','SORT','ACTIVE'])->Fetch();
        $element = new CIBlockElement;
        $pageId = $element->Add([
            'IBLOCK_ID'=>$pagesId, 'CODE'=>$entry['code'], 'NAME'=>$section['NAME'] ?? $entry['title'],
            'SORT'=>$section['SORT'] ?? (100+$pos*10), 'ACTIVE'=>$section['ACTIVE'] ?? 'Y',
            'PREVIEW_TEXT'=>$section['DESCRIPTION'] ?? '', 'PROPERTY_VALUES'=>['SPORT_PAGE'=>$entry['sport'] ?? '']
        ]);
        if (!$pageId) throw new RuntimeException($element->LAST_ERROR);
        $filters = [];
        if ($section) $filters[] = ['SECTION_ID'=>$section['ID']];
        if (isset($entry['sport'])) $filters[] = ['PROPERTY_SPORT'=>$entry['sport']];
        foreach ($filters as $filter) {
            $items = CIBlockElement::GetList([], ['IBLOCK_ID'=>$catalogId]+$filter, false, false, ['ID']);
            while ($item=$items->Fetch()) $assignments[$item['ID']][$pageId]=$pageId;
        }
        if (!$section) continue;
        if (isset($entry['sport'])) $obsolete[]=$section['ID'];
        elseif ($section['NAME']===$entry['title'] && !$sectionApi->Update($section['ID'], ['NAME'=>$entry['name']])) {
            throw new RuntimeException($sectionApi->LAST_ERROR);
        }
    }
    foreach ($assignments as $itemId=>$pageIds) {
        CIBlockElement::SetPropertyValuesEx($itemId, $catalogId, ['PAGES'=>array_values($pageIds)]);
    }
    $types = [
        'futbolki'=>['Футболки',['football']], 'komplekty'=>['Комплекты формы',['basket','volley','keeper']],
        'svitery'=>['Свитеры',['hockey']], 'kostyumy'=>['Костюмы',['suit']],
        'longslivy'=>['Лонгсливы',['hood']], 'kurtki'=>['Куртки',['jacket']]
    ];
    $seedCodes=array_column($definitions,'code');
    foreach ($types as $code=>[$name,$productCodes]) {
        $folder=CIBlockSection::GetList([], ['IBLOCK_ID'=>$catalogId,'=CODE'=>$code], false, ['ID'])->Fetch();
        $folderId=$folder['ID'] ?? $sectionApi->Add(['IBLOCK_ID'=>$catalogId,'CODE'=>$code,'NAME'=>$name]);
        if (!$folderId) throw new RuntimeException($sectionApi->LAST_ERROR);
        foreach ($productCodes as $productCode) {
            $item=CIBlockElement::GetList([], ['IBLOCK_ID'=>$catalogId,'=XML_ID'=>'apix_catalog_'.$productCode],false,false,['ID'])->Fetch();
            if (!$item) continue;
            $folders=[$folderId];
            $previous=CIBlockElement::GetElementGroups($item['ID'],true,['ID','CODE']);
            while ($group=$previous->Fetch()) {
                if (!in_array($group['CODE'],$seedCodes,true)) $folders[]=$group['ID'];
            }
            CIBlockElement::SetElementSection($item['ID'],array_unique($folders));
        }
    }
    // Retire only empty seed folders. Preserve any editor-created children and contents.
    foreach ($obsolete as $id) {
        if (!CIBlockElement::GetList([], ['IBLOCK_ID'=>$catalogId,'SECTION_ID'=>$id], false, ['nTopCount'=>1], ['ID'])->Fetch()
            && !CIBlockSection::GetList([], ['IBLOCK_ID'=>$catalogId,'SECTION_ID'=>$id], false, ['ID'])->Fetch()
            && !CIBlockSection::Delete($id)) throw new RuntimeException('Cannot retire empty sport section');
    }
    Option::set('main','apix_pages_id',(string)$pagesId);
    Option::set('main','apix_pages_migrated','Y');
    $connection->commitTransaction();
} catch (Throwable $error) {
    $connection->rollbackTransaction();
    throw $error;
}
CIBlock::clearIblockTagCache($catalogId);
