<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) exit;
$this->setFrameMode(true);
if (!$arResult['ITEMS']) return;
require_once $_SERVER['DOCUMENT_ROOT'].'/local/apix/home-thumbs.php';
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
        <div class="kit-photo kit-set">
            <img <?=apixThumb(0,'(max-width:650px) 34vw, min(11vw, 165px)','/team-wall/media/kit-jersey.webp')?> width="461" height="580" loading="lazy" alt="Футболка">
            <img <?=apixThumb(0,'(max-width:650px) 39vw, min(13vw, 188px)','/team-wall/media/kit-shorts.webp')?> width="540" height="570" loading="lazy" alt="Шорты">
        </div>
    <?php else:
        $fallback='/team-wall/media/'.($item['CODE']==='game'?'court':'back').'.webp'; ?>
        <img class="kit-photo" <?=apixThumb((int)($item['PREVIEW_PICTURE']['ID'] ?? 0),'(max-width:650px) 92vw, min(30vw, 462px)',$fallback)?> width="640" height="420" loading="lazy" alt="<?=$name?>">
    <?php endif; ?>
    <small>Комплект</small><h3><?=$name?></h3>
    <?php if (!empty($item['~PREVIEW_TEXT'])): ?><p><?=htmlspecialcharsbx($item['~PREVIEW_TEXT'])?></p><?php endif; ?>
    <ul><?php foreach ((array)($props['CONTENTS']['~VALUE'] ?? []) as $line): ?><li><?=htmlspecialcharsbx($line)?></li><?php endforeach; ?></ul>
    <?php if ($price): ?><strong><?=htmlspecialcharsbx($price)?></strong><?php endif; ?>
    <a class="outline" href="/#contact" data-plan="<?=$name?>">Рассчитать этот комплект</a>
</article>
<?php endforeach; ?></div>
