<?php
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\UrlRewriter;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
require_once $_SERVER['DOCUMENT_ROOT'].'/local/apix/guide-links.php';
foreach (APIX_CATALOG_ROOTS as $root) {
    UrlRewriter::add('s1',[
        'CONDITION'=>'#^/'.$root.'/[a-z0-9-]+/#','PATH'=>'/catalog/index.php',
        'RULE'=>'','ID'=>'apix:'.$root,'SORT'=>1
    ]);
}
if (Option::get('main','apix_hierarchy_v1')==='Y') return;

(static function () {
    $pages=(int)Option::get('main','apix_pages_id');
    $static=(int)Option::get('main','apix_static_id');
    if (!$pages || !$static) throw new RuntimeException('Section sources missing');
    $sources=[$pages,$static,(int)Option::get('main','apix_catalog_id'),(int)Option::get('main','apix_cases_id')];
    foreach ($sources as $block) {
        if (!$block) throw new RuntimeException('Missing content source');
        apixHomeProperty($block,'RELATED_PAGE','Связанный подраздел каталога',[
            'PROPERTY_TYPE'=>'E','LINK_IBLOCK_ID'=>$pages,'USER_TYPE'=>CIBlockPropertyElementList::USER_TYPE
        ]);
    }

    $find=static function ($block,$code) {
        return CIBlockElement::GetList([],['IBLOCK_ID'=>$block,'=CODE'=>$code],false,false,
            ['ID','CODE','NAME','IBLOCK_SECTION_ID','XML_ID'])->Fetch();
    };
    $blocks=(int)Option::get('main','apix_blocks_id');
    if (!$blocks) throw new RuntimeException('Home blocks missing');
    $landing=['PROPERTY_TYPE'=>'E','LINK_IBLOCK_ID'=>$static,'USER_TYPE'=>CIBlockPropertyElementList::USER_TYPE];
    apixHomeProperty($blocks,'LANDING','Ссылка заголовка на раздел',$landing);
    foreach ([1,2] as $position) apixHomeProperty($static,'SERVICE_PAGE_'.$position,'Производство • Страница услуги '.$position,$landing);

    $connection=Application::getConnection();
    $connection->startTransaction();
    try {
        $sections=[];
        $folders=new CIBlockSection;
        foreach (APIX_CATALOG_ROOTS as $i=>$root) {
            $guide=$find($static,$root);
            if (!$guide) throw new RuntimeException('Missing parent landing');
            $folder=CIBlockSection::GetList([],['IBLOCK_ID'=>$pages,'=CODE'=>$root],false,['ID','IBLOCK_SECTION_ID'])->Fetch();
            if (!empty($folder['IBLOCK_SECTION_ID'])) throw new RuntimeException('Unexpected nested parent');
            $sections[$root]=$folder['ID'] ?? $folders->Add([
                'IBLOCK_ID'=>$pages,'CODE'=>$root,'NAME'=>$guide['NAME'],'SORT'=>100+$i*10,'ACTIVE'=>'Y'
            ]);
            if (!$sections[$root]) throw new RuntimeException($folders->LAST_ERROR);
        }

        // Retain original element IDs, pictures, product bindings and editorial properties.
        $api=new CIBlockElement;
        $ids=[];
        foreach (json_decode(file_get_contents(__DIR__.'/categories.json'),true,512,JSON_THROW_ON_ERROR) as $definition) {
            $code=$definition['code'];
            $row=$find($pages,$code);
            if (!$row) throw new RuntimeException('Expected child missing');
            $ids[$code]=(int)$row['ID'];
            $section=(int)$sections[isset($definition['sport'])?'teamwear':'sewing'];
            if ((int)$row['IBLOCK_SECTION_ID']===$section) continue;
            $members=[$section];
            $previous=CIBlockElement::GetElementGroups($row['ID'],true,['ID']);
            while ($member=$previous->Fetch()) $members[]=(int)$member['ID'];
            if (!$api->Update($row['ID'],['IBLOCK_SECTION_ID'=>$section,'IBLOCK_SECTION'=>array_unique($members)]))
                throw new RuntimeException($api->LAST_ERROR);
            if ((int)$find($pages,$code)['IBLOCK_SECTION_ID']!==$section) throw new RuntimeException('Section was not saved');
        }

        $sort=100;
        foreach (require __DIR__.'/print-pages.php' as [$garment,$name,$question,$answer,$faq,$reply]) {
            // Element codes are unique across the whole iblock, including the sewing section.
            $code=$garment.'-logo';
            $title='Печать на '.$name.' с логотипом';
            $existing=$find($pages,$code);
            $xml='apix_print_'.$code;
            if (!isset($ids[$garment]) || ($existing && $existing['XML_ID']!==$xml)) throw new RuntimeException('Unexpected print page');
            $id=$existing['ID'] ?? $api->Add([
                'IBLOCK_ID'=>$pages,'IBLOCK_SECTION_ID'=>$sections['printing'],'CODE'=>$code,'XML_ID'=>$xml,'NAME'=>$title,
                'ACTIVE'=>'Y','SORT'=>$sort,'PREVIEW_TEXT'=>$answer,
                'PROPERTY_VALUES'=>['SHORT_NAME'=>'Печать на '.$name,'V2_HEADLINE'=>$title.' — APIX',
                    'V2_QUESTION'=>$question,'V2_ANSWER'=>$answer,'V2_ACTION_TEXT'=>'Рассчитать нанесение','RELATED_PAGE'=>$ids[$garment]]
            ]);
            if (!$id) throw new RuntimeException($api->LAST_ERROR);
            if ((int)$find($pages,$code)['IBLOCK_SECTION_ID']!==(int)$sections['printing']) throw new RuntimeException('Print page outside section');
            apixSeedPairs($pages,$id,'FAQ','Вопросы и ответы',[['DESCRIPTION'=>$faq,'VALUE'=>$reply]]);
            $sort+=10;
        }

        // Replace seeded related URLs with editable element references, never HTTP redirects.
        foreach ($sources as $block) {
            $records=CIBlockElement::GetList([],['IBLOCK_ID'=>$block],false,false,['ID','PROPERTY_V2_RELATED','PROPERTY_RELATED_PAGE']);
            while ($record=$records->Fetch()) {
                if (!empty($record['PROPERTY_RELATED_PAGE_VALUE']) ||
                    !preg_match('~^/catalog/([a-z0-9-]+)/$~D',(string)$record['PROPERTY_V2_RELATED_VALUE'],$match) ||
                    !isset($ids[$match[1]])) continue;
                $target=$ids[$match[1]];
                CIBlockElement::SetPropertyValuesEx($record['ID'],$block,['RELATED_PAGE'=>$target,'V2_RELATED'=>false]);
                $saved=CIBlockElement::GetProperty($block,$record['ID'],[],['CODE'=>'RELATED_PAGE'])->Fetch();
                if ((int)$saved['VALUE']!==$target) throw new RuntimeException('Related page not saved');
            }
        }

        // The parent automatically lists its children. Keep supplemental editorial links.
        foreach (['teamwear','sewing','home'] as $root) {
            $owner=$find($static,$root)['ID'];
            $prop=$root==='home'?'INFO_LINKS':'GUIDE_LINKS';
            $links=CIBlockElement::GetProperty($static,$owner,['sort'=>'asc','id'=>'asc'],['CODE'=>$prop]);
            $pairs=[];
            $changed=false;
            while ($link=$links->Fetch()) {
                $path=$link['VALUE'];
                if (!$path) continue;
                if ($root!=='home' && preg_match('~^/catalog/([a-z0-9-]+)/$~D',$path,$match) && isset($ids[$match[1]])) {
                    $changed=true;
                    continue;
                }
                if ($path==='/#work' || $path==='/#brands') {
                    $path=$path==='/#work'?'/order/':'/brands/';
                    $changed=true;
                }
                $pairs[]=['VALUE'=>$path,'DESCRIPTION'=>$link['DESCRIPTION']];
            }
            if ($changed) CIBlockElement::SetPropertyValues($owner,$static,$pairs ?: false,$prop);
        }
        foreach (['sports'=>'teamwear','clothes'=>'sewing','work'=>'order'] as $key=>$target) {
            $owner=$find($blocks,$key);
            if ($owner && modelContentEmpty($blocks,$owner['ID'],'LANDING')) {
                CIBlockElement::SetPropertyValuesEx($owner['ID'],$blocks,['LANDING'=>$find($static,$target)['ID']]);
            }
        }
        $home=$find($static,'home');
        CIBlockElement::SetPropertyValuesEx($home['ID'],$static,[
            'SERVICE_PAGE_1'=>$find($static,'printing')['ID'],'SERVICE_PAGE_2'=>$find($static,'brands')['ID']
        ]);
        $iblock=new CIBlock;
        if (!$iblock->Update($pages,['SECTION_PAGE_URL'=>'/#SECTION_CODE#/','DETAIL_PAGE_URL'=>'/#SECTION_CODE#/#ELEMENT_CODE#/']))
            throw new RuntimeException($iblock->LAST_ERROR);
        $connection->commitTransaction();
    } catch (Throwable $e) {
        $connection->rollbackTransaction();
        throw $e;
    }
    foreach ([...$sources,$blocks] as $block) CIBlock::clearIblockTagCache($block);
    Option::set('main','apix_hierarchy_v1','Y');
})();
