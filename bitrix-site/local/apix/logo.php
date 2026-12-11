<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
$key = $_GET['file'] ?? '';
if (!is_string($key) || !preg_match('/^[a-f0-9]{32}\.(png|jpg|pdf)$/D',$key)
    || !\Bitrix\Main\Loader::includeModule('iblock') || !$USER->IsAuthorized()
    || CIBlock::GetPermission((int)\Bitrix\Main\Config\Option::get('main','apix_requests_id')) < 'R') { http_response_code(403); exit; }
$path = dirname($_SERVER['DOCUMENT_ROOT']).'/apix-private/'.$key;
if (!is_file($path)) { http_response_code(404); exit; }
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="logo.'.pathinfo($key,PATHINFO_EXTENSION).'"');
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
readfile($path);
