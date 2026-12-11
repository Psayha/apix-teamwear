<?php
require $_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php";
$APPLICATION->SetTitle("Пошив спортивной формы для команд в Чебоксарах — APIX");
?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/hero.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/sports.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/catalog.php",
], false); ?>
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
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/reviews.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/faq.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/contact.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/gallery.php",
], false); ?>
<?php require $_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"; ?>
