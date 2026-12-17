<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

function apixSeoText(array $entry, string $source): void {
    global $APPLICATION;
    $text = trim((string)($entry['SEO_TEXT'] ?? ''));
    $heading = trim((string)($entry['SEO_HEADING'] ?? ''));
    if ($text==='') {
        if (!$APPLICATION->GetShowIncludeAreas()) return;
        $block = (int)\Bitrix\Main\Config\Option::get('main','apix_'.$source.'_id');
        if (!$block || CIBlock::GetPermission($block)<'W') return;
    }
    apixEditArea('apix_seo_text', $source, (int)$entry['ID'], 'Изменить SEO-текст');
    if ($text==='') {
        echo '<div id="apix_seo_text" class="apix-editor-note">Добавить SEO-текст</div>';
        return;
    }
    ?>
    <div id="apix_seo_text" class="seo-copy">
        <?php if ($heading!==''): ?><h2><?=htmlspecialcharsbx($heading)?></h2><?php endif; ?>
        <?php foreach (preg_split('/\n[ \t]*\n(?:[ \t]*\n)*/',str_replace(["\r\n","\r"],"\n",$text)) as $paragraph): ?>
            <p><?=nl2br(htmlspecialcharsbx(trim($paragraph)))?></p>
        <?php endforeach; ?>
    </div>
    <?php
}
