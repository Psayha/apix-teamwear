<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
?>
<h1><?= htmlspecialcharsbx($arParams['APIX_TITLE']) ?></h1>
<?php if ($arResult['PREVIEW_TEXT']): ?><div><?= $arResult['PREVIEW_TEXT'] ?></div><?php endif; ?>
<?php if ($arResult['DETAIL_TEXT']): ?><div><?= $arResult['DETAIL_TEXT'] ?></div><?php endif; ?>
