<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) { die(); }
$name = htmlspecialcharsbx($arResult['~NAME']);
$sport = (array)$arResult['PROPERTIES']['SPORT']['~VALUE'];
?>
<section class="detail"><a href="<?= $arParams['APIX_KIND'] === 'cases' ? '/cases/' : '/catalog/' ?>"><?= $arParams['APIX_KIND'] === 'cases' ? 'Наши работы' : 'Каталог' ?></a><h1><?= $name ?></h1><div class="duo"><div class="large"><img src="<?= htmlspecialcharsbx($arResult['PREVIEW_PICTURE']['SRC'] ?? $arResult['DETAIL_PICTURE']['SRC'] ?? '') ?>" alt="<?= $name ?>"></div><div><small><?= htmlspecialcharsbx(implode(' · ', $sport)) ?></small>
<?= $arResult['DETAIL_TEXT'] ?><p><a class="btn" href="/#contact" data-reference="<?= htmlspecialcharsbx($arParams['APIX_KIND']).':'.(int)$arResult['ID'] ?>" data-request="<?= $name ?>" data-sport-request="<?= htmlspecialcharsbx(reset($sport) ?: '') ?>">Обсудить пошив</a></p></div></div></section>
