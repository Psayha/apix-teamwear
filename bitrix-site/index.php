<?php
require $_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php";
$APPLICATION->SetTitle("Пошив спортивной формы для команд в Чебоксарах — APIX");
?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/hero.php",
], false); ?>
<?php require __DIR__.'/local/apix/home-pages.php'; require __DIR__.'/local/apix/home-sports.php'; ?>
<?php require __DIR__.'/local/apix/home-catalog.php'; ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/cases.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/work.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/factory.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/prices.php",
], false); ?>
<?php require __DIR__.'/local/apix/home-reviews.php'; ?>
<?php require_once __DIR__.'/local/apix/faq.php'; apixFaq(0,0,'home'); ?>

<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/gallery.php",
], false); ?>
<?php require $_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"; ?>
