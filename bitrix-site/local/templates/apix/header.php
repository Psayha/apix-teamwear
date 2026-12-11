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
<?php
// Public scripts left by the installation wizard also load the site header.
$publicPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!defined('APIX_ERROR_PAGE') && !preg_match('~^/(?:$|index\.php$|(?:catalog|product|cases|contacts|prices|production|bitrix)(?:/|$))~D', (string)$publicPath)) {
    require $_SERVER['DOCUMENT_ROOT'].'/local/apix/not-found.php';
    require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
    exit;
}
?>
