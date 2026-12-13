<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="<?= LANG_CHARSET ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php $APPLICATION->ShowTitle(); ?></title>
  <?php
  \Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/script.js');
  $preview = ($_GET['apix_preview'] ?? '') === '2' && $GLOBALS['USER']->IsAdmin();
  if ($preview) {
      define('APIX_COLLECTION_PREVIEW', true);
      header('Cache-Control: private, no-store');
      \Bitrix\Main\Page\Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/collection.css');
      \Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/collection.js');
      require_once $_SERVER['DOCUMENT_ROOT'].'/local/apix/storefront.php';
      \Bitrix\Main\Page\Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/storefront.css');
      \Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH.'/storefront.js');
  }
  // Ignore the starter site's inherited keywords, preserving editorial metadata.
  if ($APPLICATION->GetProperty('keywords') === 'мягкая мебель, офисная мебель, мебель для кухни, детская мебель') {
      $APPLICATION->SetPageProperty('keywords', '');
  }
  $APPLICATION->ShowHead();
  ?>
</head>
<body<?= $preview ? ' class="collection-preview"' : '' ?>>
<div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>
<?php if (defined('APIX_COLLECTION_PREVIEW')) require $_SERVER['DOCUMENT_ROOT'].'/local/apix/navigation.php';
else $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/header.php",
], false); ?>
<main>
<?php
// Public scripts left by the installation wizard also load the site header.
$publicPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!defined('APIX_ERROR_PAGE') && !preg_match('~^/(?:$|index\.php$|(?:catalog|product|cases|contacts|prices|production|privacy|cookies|consent|details|bitrix)(?:/|$))~D', (string)$publicPath)) {
    require $_SERVER['DOCUMENT_ROOT'].'/local/apix/not-found.php';
    require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
    exit;
}
?>
