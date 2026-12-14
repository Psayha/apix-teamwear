<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$reviews=array_filter($arResult['ITEMS'],static fn($r)=>trim(strip_tags($r['~PREVIEW_TEXT']))!=='');
if (!$reviews) return;
?>
<section class="block" id="reviews"><h2><?=htmlspecialcharsbx($arParams['APIX_HEADING'])?></h2>
<?php if (count($reviews)>1): ?><div class="ctrl"><button data-dir="-1" aria-label="Предыдущий отзыв">←</button><button data-dir="1" aria-label="Следующий отзыв">→</button></div><?php endif; ?>
<?php foreach ($reviews as $key=>$review):
    $this->AddEditAction($review['ID'],$review['EDIT_LINK'],CIBlock::GetArrayByID($review['IBLOCK_ID'],'ELEMENT_EDIT'));
?>
<article class="review" id="<?= $this->GetEditAreaId($review['ID']) ?>" <?= $key!==array_key_first($reviews)?'hidden':'' ?>>
<?php if (!empty($review['PREVIEW_PICTURE']['SRC'])): ?><img src="<?= htmlspecialcharsbx($review['PREVIEW_PICTURE']['SRC']) ?>" alt="" loading="lazy" width="640" height="800"><?php endif; ?>
<div><h3><?= htmlspecialcharsbx($review['~NAME']) ?></h3><p><?= nl2br(htmlspecialcharsbx(strip_tags($review['~PREVIEW_TEXT']))) ?></p></div></article>
<?php endforeach; ?></section>
