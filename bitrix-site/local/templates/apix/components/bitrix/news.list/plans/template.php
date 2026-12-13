<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) exit;
$this->setFrameMode(true);
if (!$arResult['ITEMS']) return;
?>
<div class="prices">
<?php foreach ($arResult['ITEMS'] as $item):
    $this->AddEditAction($item['ID'],$item['EDIT_LINK'],CIBlock::GetArrayByID($item['IBLOCK_ID'],'ELEMENT_EDIT'));
    $name=htmlspecialcharsbx($item['~NAME']);
    $picture=$item['PREVIEW_PICTURE']['SRC'] ?? '';
    $props=$item['PROPERTIES'];
    $price=$props['PRICE_LABEL']['~VALUE'] ?? '';
?>
<article id="<?=$this->GetEditAreaId($item['ID'])?>">
    <?php if (!$picture && $item['CODE']==='training'): ?>
        <div class="kit-photo kit-set"><img src="<?=SITE_TEMPLATE_PATH?>/team-wall/media/kit-jersey.webp" loading="lazy" alt="Футболка"><img src="<?=SITE_TEMPLATE_PATH?>/team-wall/media/kit-shorts.webp" loading="lazy" alt="Шорты"></div>
    <?php else:
        $picture=$picture ?: SITE_TEMPLATE_PATH.'/team-wall/media/'.($item['CODE']==='game'?'court':'back').'.webp'; ?>
        <img class="kit-photo" src="<?=htmlspecialcharsbx($picture)?>" width="640" height="420" loading="lazy" alt="<?=$name?>">
    <?php endif; ?>
    <small>Комплект</small><h3><?=$name?></h3>
    <?php if (!empty($item['~PREVIEW_TEXT'])): ?><p><?=htmlspecialcharsbx($item['~PREVIEW_TEXT'])?></p><?php endif; ?>
    <ul><?php foreach ((array)($props['CONTENTS']['~VALUE'] ?? []) as $line): ?><li><?=htmlspecialcharsbx($line)?></li><?php endforeach; ?></ul>
    <?php if ($price): ?><strong><?=htmlspecialcharsbx($price)?></strong><?php endif; ?>
    <a class="outline" href="/#contact" data-plan="<?=$name?>">Рассчитать этот комплект</a>
</article>
<?php endforeach; ?></div>
