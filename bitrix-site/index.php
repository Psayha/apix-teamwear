<?php
require $_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php";
$APPLICATION->SetTitle("Пошив спортивной формы для команд в Чебоксарах — APIX");
$APPLICATION->SetPageProperty('description', 'APIX шьёт игровую и тренировочную форму в Чебоксарах. Посмотрите изделия и работы для команд, узнайте цену и срок пошива.');
$APPLICATION->AddHeadString('<link rel="canonical" href="https://apixsport.ru/">', true);
$APPLICATION->AddHeadString('<script type="application/ld+json">'.json_encode([
    '@context'=>'https://schema.org', '@type'=>'Organization', '@id'=>'https://apixsport.ru/#organization',
    'name'=>'APIX', 'url'=>'https://apixsport.ru/', 'telephone'=>'+79373888933',
    'address'=>['@type'=>'PostalAddress', 'addressCountry'=>'RU', 'addressLocality'=>'Чебоксары', 'streetAddress'=>'проспект Мира, 62г'],
    'sameAs'=>['https://vk.ru/apix21']
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).'</script>', true);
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
<?php if (defined('APIX_COLLECTION_PREVIEW')):
    require __DIR__.'/local/apix/workshop.php';
    require __DIR__.'/local/apix/plans.php';
else: ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/factory.php",
], false); ?>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/prices.php",
], false); ?>
<?php endif; ?>
<?php require __DIR__.'/local/apix/home-reviews.php'; ?>
<?php require_once __DIR__.'/local/apix/faq.php'; apixFaq(0,0,'home');
if (defined('APIX_COLLECTION_PREVIEW')) require __DIR__.'/local/apix/location.php'; ?>

<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/gallery.php",
], false); ?>
<?php require $_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"; ?>
