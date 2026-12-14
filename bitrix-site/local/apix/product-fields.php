<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

// A child landing lists the product only if its ID is actually in PAGES.
function apixProductParent(array $entry, array $pages): int {
    $preferred=(int)($entry['V2_PRIMARY_PAGE'] ?? 0);
    $fallback=0;
    foreach ((array)($entry['PAGES'] ?? []) as $id) {
        $id=(int)$id;
        if (!$id || !isset($pages[$id])) continue;
        if ($id===$preferred) return $id;
        if (!$fallback) $fallback=$id;
    }
    return $fallback;
}

function apixProductTitle(array $item, array $seo): string {
    $heading=trim((string)($seo['ELEMENT_PAGE_TITLE'] ?? ''));
    if ($heading==='') $heading=trim((string)($item['V2_PRODUCT_H1'] ?? ''));
    if ($heading!=='') return $heading;
    $name=trim($item['NAME']);
    return preg_match('/на заказ$/iuD',$name) ? $name : $name.' на заказ';
}
