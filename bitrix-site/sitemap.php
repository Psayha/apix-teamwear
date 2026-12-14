<?php
define('NO_KEEP_STATISTIC', true);
define('PUBLIC_AJAX_MODE', true);
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';

use Bitrix\Main\Config\Option;
if (!\Bitrix\Main\Loader::includeModule('iblock')) {
    http_response_code(503);
    exit;
}
require_once __DIR__.'/local/apix/guide-links.php';
$guides = apixGuideLinks();
$routes = array_merge(['/', '/catalog/', '/cases/', '/production/', '/prices/', '/contacts/'],array_keys($guides));
if (!(int)Option::get('main','apix_pages_id')) {
    http_response_code(503);
    exit;
}
$routes=array_merge($routes,array_keys(apixCatalogTree()['paths']));
$sources = ['product'=>'catalog', 'cases'=>'cases'];
if (isset($guides['/blog/'])) $sources['blog']='blog';
foreach ($sources as $prefix=>$source) {
    $id = (int)Option::get('main', 'apix_'.$source.'_id');
    if (!$id) {
        http_response_code(503);
        exit;
    }
    $rows = CIBlockElement::GetList(['ID'=>'ASC'], [
        'IBLOCK_ID'=>$id, 'ACTIVE'=>'Y', 'ACTIVE_DATE'=>'Y',
        'CHECK_PERMISSIONS'=>'Y', 'PERMISSIONS_BY'=>0, 'MIN_PERMISSION'=>'R'
    ], false, false, ['CODE']);
    while ($row = $rows->Fetch()) {
        if (preg_match('/^[a-z0-9-]+$/D', $row['CODE'])) $routes[] = '/'.$prefix.'/'.$row['CODE'].'/';
    }
}
$APPLICATION->RestartBuffer();
header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach (array_unique($routes) as $route): ?>
  <url><loc>https://apixsport.ru<?= htmlspecialchars($route, ENT_XML1, 'UTF-8') ?></loc></url>
<?php endforeach; ?>
</urlset>
