<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
use Bitrix\Main\Config\Option;
function finishRequest($state) {
    $_SESSION['APIX_REQUEST_STATUS'] = $state;
    $from = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH);
    $safe = is_string($from) && preg_match('~^/(?:$|(?:product|catalog|cases|contacts|prices|production)/(?:[a-z0-9-]+/)?)$~D', $from);
    LocalRedirect(($safe ? $from : '/').'#contact', true, '303 See Other');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !check_bitrix_sessid()) { http_response_code(403); exit; }
function field($name, $max) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
}
$name = field('name',120);
$phone = field('tel',25);
if (!$name || !preg_match('/^\+?[\d\s()\-]{10,22}$/D',$phone) || !field('consent',1)) { finishRequest('invalid'); }
if (time() - ($_SESSION['APIX_REQUEST_AT'] ?? 0) < 30) { finishRequest('wait'); }
if (!\Bitrix\Main\Loader::includeModule('iblock')) { finishRequest('failed'); }
$block = (int)Option::get('main','apix_requests_id');
if (!$block) { finishRequest('failed'); }
$file = $_FILES['logo'] ?? [];
$stored = null;
if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5*1024*1024 || !is_uploaded_file($file['tmp_name'])) { finishRequest('invalid'); }
    $types = ['image/png'=>'png','image/jpeg'=>'jpg','application/pdf'=>'pdf'];
    $ext = $types[(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])] ?? null;
    if (!$ext) { finishRequest('invalid'); }
    $dir = dirname($_SERVER['DOCUMENT_ROOT']).'/apix-private';
    if (!is_dir($dir) && !mkdir($dir,0700) && !is_dir($dir)) { finishRequest('failed'); }
    $key = bin2hex(random_bytes(16)).'.'.$ext;
    $stored = $dir.'/'.$key;
    if (!move_uploaded_file($file['tmp_name'],$stored)) { finishRequest('failed'); }
}
$el = new CIBlockElement;
$id = $el->Add(['IBLOCK_ID'=>$block,'ACTIVE'=>'Y','NAME'=>$name,'PREVIEW_TEXT'=>field('comment',3000),'PREVIEW_TEXT_TYPE'=>'text','PROPERTY_VALUES'=>['PHONE'=>$phone,'SPORT'=>field('sport',60),'QUANTITY'=>field('quantity',40),'LOGO'=>isset($key)?'/local/apix/logo.php?file='.$key:'','CONSENT'=>'Да']]);
if (!$id) {
    if ($stored) { unlink($stored); }
    finishRequest('failed');
}
$_SESSION['APIX_REQUEST_AT'] = time();
$to = COption::GetOptionString('main','email_from');
if (check_email($to)) {
    CEvent::Send('FEEDBACK_FORM', SITE_ID, ['AUTHOR'=>'APIX','AUTHOR_EMAIL'=>$to,'EMAIL_TO'=>$to,'TEXT'=>'Новая заявка APIX №'.$id.'. Откройте инфоблок «Заявки APIX» в панели управления.']);
}
finishRequest('ok');
