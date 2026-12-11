<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) { die(); }
$name = htmlspecialcharsbx($arResult['~NAME']);
$sport = (array)$arResult['PROPERTIES']['SPORT']['~VALUE'];
?>
<section class="detail"><a href="/#catalog">Каталог</a><h1><?= $name ?></h1><div class="duo"><div class="large"><img src="<?= htmlspecialcharsbx($arResult['PREVIEW_PICTURE']['SRC'] ?? $arResult['DETAIL_PICTURE']['SRC'] ?? '') ?>" alt="<?= $name ?>"></div><div><small><?= htmlspecialcharsbx(implode(' · ', $sport)) ?></small>
<?= $arResult['DETAIL_TEXT'] ?><p><a class="btn" href="/?sport=<?= rawurlencode(reset($sport) ?: '') ?>&amp;item=<?= rawurlencode($arResult['~NAME']) ?>#contact">Обсудить пошив</a></p></div></div></section>
