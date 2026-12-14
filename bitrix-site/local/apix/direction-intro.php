<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
require_once __DIR__.'/home-thumbs.php';
$photo=(int)($entry['LOOK_PHOTO'] ?? 0);
$fileId=$photo ?: (int)($entry['LOOK_SKETCH'] ?? 0);
$look=$fileId ? CFile::GetFileArray($fileId) : false;
$alt=trim((string)($entry[$photo?'LOOK_ALT':'SKETCH_ALT'] ?? '')) ?: $title;
$topics=[];
// Only one relationship to maintain: the print page points to the garment.
if ($branch['parent']==='/sewing/') {
    foreach ($tree['pages'] as $candidate) {
        if ($candidate['parent']==='/printing/' && $candidate['related']===(int)$page['ID']) {
            $topics[$candidate['url']]=$candidate['name'];
        }
    }
}
if ($related!==$branch['url'] && isset($links[$related])) $topics[$related]=$links[$related];
apixEditArea('faq','pages',(int)$page['ID'],'Изменить вопросы и ответы');
?>
<div class="direction-intro<?=$look?' with-photo':''?>"<?=apixDirectionArea($page,'direction')?>>
    <h1><?=htmlspecialcharsbx($title)?></h1>
    <?php if ($look): ?>
        <figure class="direction-look">
            <img <?=apixThumb($look,'(max-width:760px) 94vw, min(43vw, 600px)','',[360,480,640,960,1200])?>
                 width="<?=(int)$look['WIDTH']?>" height="<?=(int)$look['HEIGHT']?>" fetchpriority="high" alt="<?=htmlspecialcharsbx($alt)?>">
            <?php if (!$photo): ?><figcaption>Визуализация</figcaption><?php endif; ?>
        </figure>
    <?php endif; ?>
    <div class="direction-copy">
        <?php if ($entry['V2_QUESTION']): ?><h2 class="direction-question"><?=htmlspecialcharsbx($entry['V2_QUESTION'])?></h2><?php endif; ?>
        <p class="collection-intro"><?=htmlspecialcharsbx($entry['V2_ANSWER'] ?: $description)?></p>
        <?php if ($look): ?>
            <?php collectionCTA($cta,'Категория'); ?>
            <?php if (!empty($entry['LOOK_NOTE'])): ?><p class="model-note"><?=htmlspecialcharsbx($entry['LOOK_NOTE'])?></p><?php endif; ?>
        <?php endif; ?>
    </div>
</div>
