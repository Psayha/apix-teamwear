<?php
use Bitrix\Main\Config\Option;
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
\Bitrix\Main\Loader::includeModule('iblock');
require_once __DIR__.'/editor.php';
require_once __DIR__.'/guide-links.php';
function apixStatic(string $code='home'): array {
    static $cache=[];
    if (isset($cache[$code])) return $cache[$code];
    $block=(int)Option::get('main','apix_static_id');
    if (!$block) return [];
    $el=CIBlockElement::GetList([],['IBLOCK_ID'=>$block,'=CODE'=>$code,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,false,
        ['ID','IBLOCK_ID','NAME','DETAIL_TEXT'])->GetNextElement();
    if (!$el) return [];
    $row=$el->GetFields();
    $values=['ID'=>$row['ID'],'NAME'=>$row['~NAME'],'TEXT'=>$row['~DETAIL_TEXT'] ?? ''];
    foreach ($el->GetProperties() as $key=>$prop) {
        $raw=$prop['~VALUE'] ?? $prop['VALUE'];
        if (!is_array($raw)) {
            $values[$key]=(string)$raw;
            continue;
        }
        foreach ($raw as $i=>$text) {
            $label=$prop['~DESCRIPTION'][$i] ?? $prop['DESCRIPTION'][$i] ?? '';
            if ($label!=='' && trim((string)$text)!=='') $values[$key][]=[$label,$text];
        }
    }
    return $cache[$code]=$values;
}
function apixSetting(string $key): string {
    return htmlspecialcharsbx(apixStatic()[$key] ?? '');
}
function apixPairs(string $key): array {
    $items=apixStatic()[$key] ?? [];
    return is_array($items)?$items:[];
}
function apixEditStatic(string $code, string $title): void {
    global $APPLICATION;
    if (!$APPLICATION->GetShowIncludeAreas() || !($id=apixStatic($code)['ID'] ?? 0)) return;
    $buttons=CIBlock::GetPanelButtons((int)Option::get('main','apix_static_id'),$id,0,['SECTION_BUTTONS'=>false,'SESSID'=>false]);
    $url=$buttons['edit']['edit_element']['ACTION_URL'] ?? '';
    if ($url) $APPLICATION->AddPanelButton(['ID'=>'apix_static_'.$code,'TEXT'=>$title,'HREF'=>$url,'MAIN_SORT'=>300,'SORT'=>20]);
}
function apixNavigation(): array {
    static $groups;
    if (isset($groups)) return $groups;
    $tree=apixCatalogTree();
    $groups=['roots'=>$tree['roots'],'row'=>[],'models'=>[],'guides'=>array_diff_key(apixGuideLinks(),$tree['roots'])];
    foreach ($tree['pages'] as $page) {
        if ($page['featured']) $groups['row'][$page['url']]=$page['label'];
    }
    $block=(int)Option::get('main','apix_catalog_id');
    if (!$block) return $groups;
    $rows=CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'],[
        'IBLOCK_ID'=>$block,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'
    ],false,false,['NAME','CODE']);
    while ($row=$rows->Fetch()) {
        if ($row['CODE']) $groups['models']['/product/'.rawurlencode($row['CODE']).'/']=$row['NAME'];
    }
    return $groups;
}
function apixNavLinks($links) {
    foreach ($links as $url=>$name) {
        $current=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)===$url;
        echo '<a href="'.htmlspecialcharsbx($url).'"'.($current?' aria-current="page"':'').'>'.htmlspecialcharsbx($name).'</a>';
    }
}
function apixInfoLinks() {
    $links=[];
    foreach (apixPairs('INFO_LINKS') as [$name,$path]) {
        if (preg_match('~^/(?!/)[a-zA-Z0-9_/#-]*$~D',$path)) $links[$path]=$name;
    }
    if (!$links) $links=['/production/'=>'Производство','/cases/'=>'Наши работы','/prices/'=>'Комплекты и расчёт','/order/'=>'Как заказать','/contacts/'=>'Контакты'];
    return $links + array_intersect_key(apixGuideLinks(),['/sizes/'=>true,'/blog/'=>true]);
}
function apixDocuments() {
    return ['/details/'=>'Реквизиты','/privacy/'=>'Политика обработки данных','/consent/'=>'Согласие на обработку данных','/cookies/'=>'Файлы cookie'];
}
