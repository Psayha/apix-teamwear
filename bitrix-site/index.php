<?php
require $_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php";
$home = apixStatic();
$APPLICATION->SetTitle(($home['V2_HEADLINE'] ?? '') ?: 'Пошив спортивной формы для команд в Чебоксарах — APIX');
$APPLICATION->SetPageProperty('description', ($home['SEO_DESCRIPTION'] ?? '') ?: 'APIX шьёт игровую и тренировочную форму в Чебоксарах. Посмотрите изделия и работы для команд, узнайте цену и срок пошива.');
$APPLICATION->AddHeadString('<link rel="canonical" href="https://apixsport.ru/">', true);
$APPLICATION->AddHeadString('<script type="application/ld+json">'.json_encode([
    '@context'=>'https://schema.org', '@type'=>'Organization', '@id'=>'https://apixsport.ru/#organization',
    'name'=>'APIX', 'url'=>'https://apixsport.ru/', 'telephone'=>apixPhone(true),
    'address'=>['@type'=>'PostalAddress', 'addressCountry'=>'RU', 'addressLocality'=>'Чебоксары', 'streetAddress'=>preg_replace('/^Чебоксары,\s*/u','',apixStatic()['WORK_ADDRESS'] ?? '')],
    'sameAs'=>[apixVk()]
], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).'</script>', true);
?>
<?php require __DIR__.'/local/apix/home-hero.php'; ?>
<?php require __DIR__.'/local/apix/home-pages.php'; require __DIR__.'/local/apix/home-sports.php'; ?>
<?php require __DIR__.'/local/apix/home-catalog.php'; ?>
<?php require __DIR__.'/local/apix/home-cases.php'; ?>
<?php require __DIR__.'/local/apix/home-work.php'; ?>
<?php
    require __DIR__.'/local/apix/workshop.php';
    require __DIR__.'/local/apix/plans.php';
?>
<?php require __DIR__.'/local/apix/home-reviews.php'; ?>
<?php require_once __DIR__.'/local/apix/faq.php'; apixFaq(0,0,'home');
require __DIR__.'/local/apix/location.php'; ?>

<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/gallery.php",
], false); ?>
<?php require $_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"; ?>
