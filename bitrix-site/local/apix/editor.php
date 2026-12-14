<?php
use Bitrix\Main\Config\Option;
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

function apixBlocks(): array {
    static $blocks;
    if (isset($blocks)) return $blocks;
    $blocks=[];
    $fields=['HEADING','COPY','CTA','SECONDARY','SLOGAN','LANDING'];
    $id=(int)Option::get('main','apix_blocks_id');
    if (!$id || Option::get('main','apix_home_editor_v1')!=='Y') {
        foreach (require __DIR__.'/block-defaults.php' as $code=>$row) {
            $blocks[$code]=array_combine($fields,array_pad(array_slice($row,1),count($fields),''));
        }
        return $blocks;
    }
    $select=['ID','IBLOCK_ID','CODE','PREVIEW_PICTURE'];
    foreach ($fields as $field) $select[]='PROPERTY_'.$field;
    $rows=CIBlockElement::GetList([],['IBLOCK_ID'=>$id,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,false,$select);
    while ($row=$rows->Fetch()) {
        $item=['ID'=>(int)$row['ID'],'IMAGE'=>(int)$row['PREVIEW_PICTURE']];
        foreach ($fields as $field) $item[$field]=trim((string)($row['PROPERTY_'.$field.'_VALUE'] ?? ''));
        $blocks[$row['CODE']]=$item;
    }
    return $blocks;
}
function apixCopy(string $code,string $field='HEADING'): string {
    return htmlspecialcharsbx(apixBlocks()[$code][$field] ?? '');
}
function apixBlockHeading(string $code): string {
    $label=apixCopy($code);
    $url=apixGuidePages()[apixBlocks()[$code]['LANDING'] ?? 0]['url'] ?? '';
    return $url ? '<a href="'.htmlspecialcharsbx($url).'">'.$label.'</a>' : $label;
}
function apixPhoto(string $code,string $fallback): string {
    $id=apixBlocks()[$code]['IMAGE'] ?? 0;
    return htmlspecialcharsbx(($id?CFile::GetPath($id):'') ?: SITE_TEMPLATE_PATH.$fallback);
}

// Use Bitrix permission-aware actions. Never cache the generated popups in shared HTML.
function apixEditArea(string $area,string $source,int $element,string $label,bool $add=false): void {
    global $APPLICATION;
    if (!$APPLICATION->GetShowIncludeAreas() || (!$element && !$add)) return;
    $block=(int)Option::get('main','apix_'.$source.'_id');
    if (!$block) return;
    $buttons=CIBlock::GetPanelButtons($block,$element,0,['SECTION_BUTTONS'=>false,'SESSID'=>false]);
    $url=$buttons['edit'][$add?'add_element':'edit_element']['ACTION_URL'] ?? '';
    if (!$url) return;
    $APPLICATION->SetEditArea($area,[[
        'TITLE'=>$label,'ICON'=>'bx-context-toolbar-'.($add?'create':'edit').'-icon',
        'URL'=>'javascript:'.$APPLICATION->GetPopupLink(['URL'=>$url,'PARAMS'=>['width'=>850,'height'=>600,'resizable'=>true]])
    ]]);
}
function apixBlockArea(string $code,string $label='Изменить текст',string $id=''): string {
    $area=$id ?: 'apix_'.$code;
    apixEditArea($area,'blocks',apixBlocks()[$code]['ID'] ?? 0,$label);
    return ' id="'.$area.'"';
}
function apixHomeArea(string $area,string $label): void {
    apixEditArea($area,'static',apixStatic()['ID'] ?? 0,$label);
}
function apixDirectionArea(array $entry,string $prefix): string {
    $id=$prefix.'_'.(int)$entry['ID'];
    apixEditArea($id,'pages',(int)$entry['ID'],'Изменить направление');
    return ' id="'.$id.'"';
}
function apixPhone(bool $link=false): string {
    $phone=apixStatic()['PUBLIC_PHONE'] ?? '';
    $digits=preg_replace('/\D/','',$phone);
    if (!preg_match('/^[0-9]{10,15}$/D',$digits)) {
        $phone='+7 (937) 388-89-33';
        $digits='79373888933';
    }
    return $link?'+'.$digits:htmlspecialcharsbx($phone);
}
function apixVk(): string {
    $url=apixStatic()['VK_LINK'] ?? '';
    return preg_match('~^https://(?:www\.)?vk\.(?:ru|com)/[a-zA-Z0-9._/-]+$~D',$url)?$url:'https://vk.ru/apix21';
}
function apixLogo(): string {
    $id=(int)(apixStatic()['SITE_LOGO'] ?? 0);
    return htmlspecialcharsbx(($id?CFile::GetPath($id):'') ?: SITE_TEMPLATE_PATH.'/assets/apix.svg');
}
