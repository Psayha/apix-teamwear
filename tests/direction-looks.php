<?php
if (PHP_SAPI!=='cli') exit(1);
define('B_PROLOG_INCLUDED', true);
$looks=require __DIR__.'/../deploy/growth-looks.php';
$images=__DIR__.'/../bitrix-site/local/templates/apix/assets/looks/';
function checkLook($condition,$text) {
    if (!$condition) throw new RuntimeException($text);
}
checkLook(count($looks)===19,'Coverage');
foreach ($looks as $code=>$data) {
    $file=$images.$code.'.webp';
    $meta=getimagesize($file);
    checkLook($data[0] && $meta['mime']==='image/webp' && $meta[0]===$meta[1] && filesize($file)<110000,$code);
}
class CFile {
    static function GetFileArray($id) {
        return ['SRC'=>'/'.$id.'.webp','WIDTH'=>300,'HEIGHT'=>300,'CONTENT_TYPE'=>'image/webp'];
    }
}
function htmlspecialcharsbx($text) { return htmlspecialchars($text,ENT_QUOTES); }
function apixEditArea(...$args) {}
function apixDirectionArea(...$args) {return '';}
function collectionCTA($label,$origin) {echo '<button>'.$label.'</button>';}
function renderLook($fields,$related='') {
    $entry=$fields+['V2_QUESTION'=>'','V2_ANSWER'=>'Крой','SKETCH_ALT'=>'Модель','LOOK_ALT'=>'Фото "клуба"'];
    $page=['ID'=>11];
    $branch=['parent'=>'/sewing/','url'=>'/sewing/top/'];
    $tree=['pages'=>[
        ['parent'=>'/printing/','related'=>11,'url'=>'/printing/top/','name'=>'Принт'],
        ['parent'=>'/printing/','related'=>22,'url'=>'/printing/other/','name'=>'Чужая ссылка']
    ]];
    $title='Пошив';
    $cta='Расчёт';
    $links=['/sewing/other/'=>'Другое','/printing/top/'=>'Принт'];
    ob_start();
    require __DIR__.'/../bitrix-site/local/apix/direction-intro.php';
    return [ob_get_clean(),$topics];
}
[$sketch,$topics]=renderLook(['LOOK_SKETCH'=>7],'/sewing/other/');
checkLook(str_contains($sketch,'/7.webp') && str_contains($sketch,'Визуализация'),'No sketch');
checkLook(array_keys($topics)===['/printing/top/','/sewing/other/'],'Pairing');
[$real,$topics]=renderLook(['LOOK_PHOTO'=>8,'LOOK_SKETCH'=>7],'/printing/top/');
checkLook(count($topics)===1 && str_contains($real,'/8.webp') && str_contains($real,'&quot;клуба&quot;') &&
    !str_contains($real,'Визуализация') && !str_contains($real,'/7.webp'),'Photo override');
checkLook(!str_contains(renderLook([])[0],'<figure'),'Empty photo');
echo "19 images, editor override, empty view and reciprocal links OK\n";
