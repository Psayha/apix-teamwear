<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="<?= LANG_CHARSET ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="preload" as="font" type="font/woff2" crossorigin href="<?=SITE_TEMPLATE_PATH?>/assets/fonts/golos/GolosText.woff2">
  <link rel="preload" as="font" type="font/woff2" crossorigin href="<?=SITE_TEMPLATE_PATH?>/assets/fonts/exo2/italic.woff2">
  <title><?php $APPLICATION->ShowTitle(); ?></title>
  <?php
  \Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/script.js');
  \Bitrix\Main\Page\Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/collection.css');
  \Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/collection.js');
  require_once $_SERVER['DOCUMENT_ROOT'].'/local/apix/storefront.php';
  \Bitrix\Main\Page\Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/storefront.css');
  \Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/storefront.js');
  // Ignore the starter site's inherited keywords, preserving editorial metadata.
  if ($APPLICATION->GetProperty('keywords') === 'мягкая мебель, офисная мебель, мебель для кухни, детская мебель') {
      $APPLICATION->SetPageProperty('keywords', '');
  }
  $APPLICATION->ShowHead();
  ?>
  <link rel="icon" href="/favicon.ico?v=apix1" sizes="16x16 32x32 48x48 64x64">
  <link rel="icon" type="image/svg+xml" href="<?=SITE_TEMPLATE_PATH?>/assets/apix-mark.svg" sizes="any">
  <link rel="apple-touch-icon" sizes="180x180" href="<?=SITE_TEMPLATE_PATH?>/assets/apix-touch.png">
</head>
<body class="apix-site">
<div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>
<?php require $_SERVER['DOCUMENT_ROOT'].'/local/apix/navigation.php'; ?>
<main>
<?php
// Public scripts left by the installation wizard also load the site header.
$publicPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!defined('APIX_ERROR_PAGE') && !preg_match('~^/(?:$|index\.php$|(?:catalog|product|cases|contacts|prices|production|privacy|cookies|consent|details|teamwear|sewing|printing|sizes|brands|order|delivery|blog|bitrix)(?:/|$))~D', (string)$publicPath)) {
    require $_SERVER['DOCUMENT_ROOT'].'/local/apix/not-found.php';
    require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
    exit;
}
?>
