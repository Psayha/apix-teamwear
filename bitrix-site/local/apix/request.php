<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
use Bitrix\Main\Config\Option;
function finishRequest($state, $field = '') {
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        $messages = ['ok'=>'Заявка принята.', 'invalid'=>'Проверьте телефон, согласие и формат приложенного файла.', 'wait'=>'Повторите отправку через 30 секунд.', 'failed'=>'Не удалось сохранить заявку. Повторите позже.'];
        $errors = ['email'=>'Проверьте адрес электронной почты.', 'tel'=>'Введите номер телефона из 10–15 цифр.', 'consent'=>'Подтвердите согласие на обработку данных.', 'quantity'=>'Введите целое число от 1 до 999999.', 'deadline'=>'Укажите существующую дату.', 'logo'=>'Выберите PNG, JPEG или PDF размером до 5 МБ.'];
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok'=>$state==='ok', 'field'=>$field, 'message'=>$errors[$field] ?? $messages[$state], 'nextToken'=>$state==='ok' ? bin2hex(random_bytes(16)) : null], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $_SESSION['APIX_REQUEST_STATUS'] = $state;
    $from = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH);
    $safe = is_string($from) && preg_match('~^/(?:$|(?:product|catalog|cases|contacts|prices|production|teamwear|sewing|printing|brands|order|delivery|sizes|blog)/(?:[a-z0-9-]+/)?)$~D', $from);
    LocalRedirect(($safe ? $from : '/').'#contact', true, '303 See Other');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !check_bitrix_sessid()) { http_response_code(403); exit; }
function field($name, $max) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
}
$email=field('email',181);
if ($email!=='' && (strlen($email)>180 || !filter_var($email,FILTER_VALIDATE_EMAIL))) finishRequest('invalid','email');
$revision=field('consent_rev',20)==='2026-12-12'?'2026-12-12':'';
$name = field('name',120);
$phone = field('tel',25);
$token = field('token',33);
if (!preg_match('/^[a-f0-9]{32}$/D',$token)) finishRequest('invalid');
if (isset($_SESSION['APIX_SUBMITTED'][$token])) finishRequest('ok');
$digits=preg_replace('/\D/','',$phone);
if (!preg_match('/^\+?[0-9 ()-]+$/D',$phone) || !preg_match('/^[0-9]{10,15}$/D',$digits)
    || (str_starts_with($phone,'+7') && strlen($digits)!==11)) finishRequest('invalid','tel');
if (field('consent',2)!=='1') finishRequest('invalid','consent');
$quantity = field('quantity',12);
if ($quantity !== '' && !preg_match('/^[1-9][0-9]{0,5}$/D',$quantity)) finishRequest('invalid','quantity');
$sample = field('sample_number', 3);
if ($sample !== '' && !preg_match('/^[0-9]{1,2}$/D', $sample)) finishRequest('invalid');
$deadline = field('deadline',32);
if ($deadline !== '' && (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D',$deadline,$date) || !checkdate((int)$date[2],(int)$date[3],(int)$date[1]))) finishRequest('invalid','deadline');
if (time() - ($_SESSION['APIX_REQUEST_AT'] ?? 0) < 30) { finishRequest('wait'); }
if (!\Bitrix\Main\Loader::includeModule('iblock')) { finishRequest('failed'); }
$block = (int)Option::get('main','apix_requests_id');
if (!$block) { finishRequest('failed'); }
// Resolve attribution against published routes rather than storing arbitrary
// query strings, referrers or campaign labels in the request record.
function apixRequestPath(string $path): string {
    if ($path==='') return '';
    if (in_array($path,['/','/catalog/','/cases/','/production/','/prices/','/contacts/','/cookies/','/privacy/','/consent/','/details/'],true)) return $path;
    if (preg_match('~^/(product|cases|blog)/([a-z0-9-]+)/$~D',$path,$matches)) {
        $kind=$matches[1]==='product'?'catalog':$matches[1];
        $id=(int)Option::get('main','apix_'.$kind.'_id');
        if (!$id) return '';
        $row=CIBlockElement::GetList([],[
            'IBLOCK_ID'=>$id,'=CODE'=>$matches[2],'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y',
            'CHECK_PERMISSIONS'=>'Y','PERMISSIONS_BY'=>0,'MIN_PERMISSION'=>'R'
        ],false,false,['CODE'])->Fetch();
        return ($row['CODE'] ?? '')===$matches[2] ? $path : '';
    }
    if (!preg_match('~^/[a-z0-9-]+/(?:[a-z0-9-]+/)?$~D',$path)) return '';
    require_once __DIR__.'/guide-links.php';
    return isset(apixGuideLinks()[$path]) || isset(apixCatalogTree()['paths'][$path]) ? $path : '';
}
$source=field('source',120);
$blocks=['Шапка','Подвал','Плитка','Кейс','Примерка','Итог','Первый экран','Стоимость','Категория','Клуб',
    'Вопросы','Плавающая кнопка','Блог','Работы','Контакты','Комплект','Коллаж','Список цен','Срок пошива','Адрес','Производство','Страница'];
$channel=field('channel',20);
$channels=['organic'=>'Поиск','social'=>'Социальные сети','paid'=>'Реклама','email'=>'Почта','referral'=>'Другой сайт','unknown'=>'Не определён'];
$context=[
    'SOURCE'=>in_array($source,$blocks,true)?$source:'',
    'PAGE'=>apixRequestPath(field('page',500)),
];
if (isset($channels[$channel]) && ($landing=apixRequestPath(field('landing',500)))!=='') {
    $context['LANDING']=$landing;
    $context['CHANNEL']=$channels[$channel];
}
$file = $_FILES['logo'] ?? [];
$stored = null;
if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5*1024*1024 || !is_uploaded_file($file['tmp_name'])) { finishRequest('invalid','logo'); }
    $types = ['image/png'=>'png','image/jpeg'=>'jpg','application/pdf'=>'pdf'];
    $ext = $types[(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])] ?? null;
    if (!$ext) { finishRequest('invalid','logo'); }
    $dir = dirname($_SERVER['DOCUMENT_ROOT']).'/apix-private';
    if (!is_dir($dir) && !mkdir($dir,0700) && !is_dir($dir)) { finishRequest('failed'); }
    $key = bin2hex(random_bytes(16)).'.'.$ext;
    $stored = $dir.'/'.$key;
    if (!move_uploaded_file($file['tmp_name'],$stored)) { finishRequest('failed'); }
}
$el = new CIBlockElement;
$id = $el->Add(['IBLOCK_ID'=>$block,'ACTIVE'=>'Y','NAME'=>$name ?: 'Заявка на пошив','PREVIEW_TEXT'=>field('comment',3000),'PREVIEW_TEXT_TYPE'=>'text','PROPERTY_VALUES'=>$context+['PHONE'=>$phone,'EMAIL'=>$email,'CONSENT_REV'=>$revision,'CONSENT_AT'=>date('c'),'COLOR'=>field('color',40),'SAMPLE_NUMBER'=>$sample,'CATEGORY_ID'=>field('category_id',12),'SPORT'=>field('sport',60),'QUANTITY'=>$quantity,'CITY'=>field('city',120),'DEADLINE'=>$deadline,'SUBJECT'=>field('subject',250),'REFERENCE'=>field('reference',120),'LOGO'=>isset($key)?'/local/apix/logo.php?file='.$key:'','CONSENT'=>'Да']]);
if (!$id) {
    if ($stored) { unlink($stored); }
    finishRequest('failed');
}
$_SESSION['APIX_SUBMITTED'][$token] = true;
$_SESSION['APIX_SUBMITTED'] = array_slice($_SESSION['APIX_SUBMITTED'], -64, null, true);
$_SESSION['APIX_REQUEST_AT'] = time();
$to = COption::GetOptionString('main','email_from');
if (check_email($to)) {
    CEvent::Send('FEEDBACK_FORM', SITE_ID, ['AUTHOR'=>'APIX','AUTHOR_EMAIL'=>$to,'EMAIL_TO'=>$to,'TEXT'=>'Новая заявка APIX №'.$id.'. Откройте инфоблок «Заявки APIX» в панели управления.']);
}
finishRequest('ok');
