<?php
use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);

function apixImportSeo(): void {
    $flag = 'apix_seo_20261217';
    if (Option::get('main', $flag) === 'Y') return;

    $rows = json_decode(file_get_contents(__DIR__.'/seo.json'), true, 512, JSON_THROW_ON_ERROR);
    $blocks = [];
    foreach (['static','pages','catalog','cases'] as $key) {
        $id = (int)Option::get('main', 'apix_'.$key.'_id');
        if (!$id) throw new RuntimeException('Missing block '.$key);
        $blocks[$key] = $id;
        apixHomeProperty($id, 'SEO_DESCRIPTION', 'SEO · Description', [
            'PROPERTY_TYPE'=>'S', 'ROW_COUNT'=>3, 'COL_COUNT'=>70
        ]);
        if ($key==='cases') continue;
        apixHomeProperty($id, 'SEO_HEADING', 'SEO · Заголовок текста', [
            'PROPERTY_TYPE'=>'S', 'COL_COUNT'=>70
        ]);
        apixHomeProperty($id, 'SEO_TEXT', 'SEO · Текст страницы', [
            'PROPERTY_TYPE'=>'S', 'ROW_COUNT'=>12, 'COL_COUNT'=>70,
            'HINT'=>'Обычный текст. Разделяйте абзацы пустой строкой. Без текста весь блок скрыт.'
        ]);
    }

    $targets = [];
    // The public tree filters by guest visibility. Resolve imports against Bitrix section IDs.
    $sections = [];
    foreach (APIX_CATALOG_ROOTS as $root) {
        $section = CIBlockSection::GetList([], ['IBLOCK_ID'=>$blocks['pages'],'=CODE'=>$root],false,['ID'])->Fetch();
        if (empty($section['ID'])) throw new RuntimeException('Section absent');
        $sections[$root] = (int)$section['ID'];
    }
    foreach ($rows as $url=>[$title,$description]) {
        $parts = explode('/', trim($url,'/'));
        if (count($parts)===1) {
            $key = 'static';
            $filter = ['=CODE'=>$parts[0] ?: 'home'];
        } elseif (isset($sections[$parts[0]])) {
            $key = 'pages';
            $filter = ['=CODE'=>$parts[1], 'SECTION_ID'=>$sections[$parts[0]]];
        } else {
            $key = match ($parts[0]) { 'product'=>'catalog', 'cases'=>'cases' };
            $filter = ['=CODE'=>$parts[1]];
        }
        $block = $blocks[$key];
        $found = CIBlockElement::GetList([], ['IBLOCK_ID'=>$block]+$filter, false, false, ['ID']);
        $item = $found->Fetch();
        if (!$item || $found->Fetch() || isset($targets[$item['ID']]) || !$title || !$description) {
            throw new RuntimeException('Invalid SEO destination');
        }
        $targets[$item['ID']] = [$block, ['V2_HEADLINE'=>$title,'SEO_DESCRIPTION'=>$description]];
    }
    if (count($targets)!==54) throw new RuntimeException('Incomplete SEO import');

    $db = Application::getConnection();
    $db->startTransaction();
    try {
        foreach ($targets as $id=>[$block,$fields]) {
            CIBlockElement::SetPropertyValuesEx($id, $block, $fields);
            foreach ($fields as $code=>$expected) {
                $saved = CIBlockElement::GetProperty($block, $id, [], ['CODE'=>$code])->Fetch();
                if (($saved['VALUE'] ?? null)!==$expected) throw new RuntimeException('SEO verification failed');
            }
        }
        $db->commitTransaction();
    } catch (Throwable $e) {
        $db->rollbackTransaction();
        throw $e;
    }
    foreach ($blocks as $block) CIBlock::clearIblockTagCache($block);
    Option::set('main', $flag, 'Y');
}
apixImportSeo();
