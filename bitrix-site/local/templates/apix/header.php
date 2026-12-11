<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="<?= LANG_CHARSET ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php $APPLICATION->ShowTitle(); ?></title>
  <?php
  \Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/script.js');
  $APPLICATION->ShowHead();
  ?>
</head>
<body>
<div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/header.php",
], false); ?>
<main>
