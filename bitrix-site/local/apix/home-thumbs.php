<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

// Only the built-in assets use pre-generated WebP. Editor photos keep their Bitrix file ID and cache.
function apixThumb(int|array $image, string $sizes, string $fallback='', array $widths=[320,480,720]): string {
    $file=is_array($image) ? $image : ($image ? CFile::GetFileArray($image) : false);
    if (!$file && !$fallback) return '';
    $src=$file ? $file['SRC'] : SITE_TEMPLATE_PATH.$fallback;
    $sources=[];
    if ($file) {
        $width=(int)$file['WIDTH'];
        if ($width>0 && (int)$file['HEIGHT']>0 && in_array($file['CONTENT_TYPE'] ?? '',['image/jpeg','image/webp','image/png'],true)) {
            foreach ($widths as $target) {
                if ($target >= $width * .9) continue;
                $resize=CFile::ResizeImageGet($file,['width'=>$target,'height'=>$target*3],BX_RESIZE_IMAGE_PROPORTIONAL,true,false,false,78);
                if (empty($resize['src']) || empty($resize['width']) || (int)$resize['width'] >= $width) continue;
                if (!empty($resize['size']) && $resize['size'] >= $file['FILE_SIZE']) continue;
                $sources[(int)$resize['width']]=$resize['src'];
            }
        }
    } else {
        $media=[
            'kit-jersey'=>[461,180,300], 'kit-shorts'=>[540,180,300],
            'atelier'=>[1200,440,760], 'number'=>[347,216,300], 'training'=>[580,360]
        ];
        $name=basename($fallback,'.webp');
        if ($fallback==='/team-wall/media/'.$name.'.webp' && isset($media[$name])) {
            $width=array_shift($media[$name]);
            foreach ($media[$name] as $target) $sources[$target]=SITE_TEMPLATE_PATH.'/assets/thumbs/'.$name.'-'.$target.'.webp';
        }
    }
    $attrs='src="'.htmlspecialcharsbx($src).'"';
    if (!$sources) return $attrs;
    $sources[$width]=$src;
    $set=[];
    foreach ($sources as $w=>$url) $set[]=$url.' '.$w.'w';
    return $attrs.' srcset="'.htmlspecialcharsbx(implode(', ',$set)).'" sizes="'.htmlspecialcharsbx($sizes).'"';
}
