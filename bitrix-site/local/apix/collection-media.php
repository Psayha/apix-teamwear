<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

function collectionImage($id, $alt, $eager=false, $tile=false) {
    $file=CFile::GetFileArray((int)$id);
    if (!$file) return;
    if ($tile) {
        $attrs=apixThumb($file,'auto, (max-width:960px) 94vw, min(46vw, 710px)','',[240,360,480,640,960]);
        echo '<img '.$attrs.' width="'.(int)$file['WIDTH'].'" height="'.(int)$file['HEIGHT'].'" alt="'.htmlspecialcharsbx($alt).'" loading="lazy">';
        return;
    }
    $src=htmlspecialcharsbx($file['SRC']);
    $small=CFile::ResizeImageGet($file,['width'=>480,'height'=>720],BX_RESIZE_IMAGE_PROPORTIONAL,true);
    $set='';
    if ($small && (int)$small['width']>0 && $small['width']<$file['WIDTH']) {
        $set=' srcset="'.htmlspecialcharsbx($small['src']).' '.(int)$small['width'].'w, '.$src.' '.(int)$file['WIDTH'].'w" sizes="(max-width: 700px) 94vw, 560px"';
    }
    echo '<img src="'.$src.'"'.$set.' width="'.(int)$file['WIDTH'].'" height="'.(int)$file['HEIGHT'].'" alt="'.htmlspecialcharsbx($alt).'" '.($eager?'fetchpriority="high"':'loading="lazy"').'>';
}

function collectionMedia($row, $path, $eager, $zoom=false, $tile=false) {
    if ($tile) require_once __DIR__.'/home-thumbs.php';
    $first=$row['PREVIEW_PICTURE'] ?: $row['DETAIL_PICTURE'];
    if (!$first) return;
    $second=$row['DETAIL_PICTURE'];
    $hasSecond=$second && $first!=$second && CFile::GetPath($first)!==CFile::GetPath($second);
    if ($hasSecond) {
        $a=CFile::GetFileArray($first);
        $b=CFile::GetFileArray($second);
        $hasSecond=$a && $b && ($a['FILE_SIZE']!=$b['FILE_SIZE'] || $a['ORIGINAL_NAME']!==$b['ORIGINAL_NAME']);
    }
    $kit=false;
    if ($row['CODE']==='football') {
        $file=CFile::GetFileArray($first);
        $kit=($file['ORIGINAL_NAME'] ?? '')==='jersey.webp'
            && (int)$file['FILE_SIZE']===filesize($_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/team-wall/media/jersey.webp');
    }
    $actionPhoto=$hasSecond && $path && $row['CODE']==='hockey'
        && $a['ORIGINAL_NAME']==='ice.webp' && $b['ORIGINAL_NAME']==='hockey.webp';
    $crop=is_numeric($row['V2_CROP'] ?? null) ? max(0,min(100,(float)$row['V2_CROP'])) : ($zoom?34:35);
    ?>
    <div class="model-media<?=$actionPhoto?' alternate':''?>" data-gallery>
        <?php if ($path): ?><a href="<?=htmlspecialcharsbx($path)?>"><?php endif; ?>
        <div class="model-frame<?=$zoom?' ice-crop':''?>" style="--crop:<?=$crop?>%">
            <?php if ($kit): ?>
                <img class="kit-shirt" <?=$tile ? apixThumb(0,'(max-width:740px) 36vw, (max-width:960px) 28vw, min(18vw, 254px)','/team-wall/media/kit-jersey.webp') : 'src="'.SITE_TEMPLATE_PATH.'/team-wall/media/kit-jersey.webp"'?> width="461" height="580" alt="<?=htmlspecialcharsbx(($row['V2_ALT'] ?? '') ?: $row['NAME'])?>" <?=$eager?'fetchpriority="high"':'loading="lazy"'?>>
            <?php else: collectionImage($first,($row['V2_ALT'] ?? '') ?: $row['NAME'],$eager && !$actionPhoto,$tile); endif; ?>
            <?php if ($hasSecond) collectionImage($second,$row['CAPTION'] ?: $row['NAME'].' — другой вид',$eager && $actionPhoto,$tile); ?>
        </div>
        <?php if ($path): ?></a><?php endif; ?>
        <?php if ($hasSecond && !empty($row['CAPTION'])): ?><span class="frame-caption"><?=htmlspecialcharsbx($row['CAPTION'])?></span><?php endif; ?>
        <?php if ($hasSecond && !$tile):
            $label=match ($b['ORIGINAL_NAME']) {
                'hockey.webp','football.webp','basketball.webp'=>'В игре',
                'back.webp'=>'Вид сзади',
                'number.webp'=>'Номер',
                default=>'Ещё фото'
            }; ?>
            <button type="button" class="view-toggle" data-alternate="<?=$label?>"><?=$actionPhoto?'Детали':$label?></button>
        <?php endif; ?>
    </div>
    <?php
}
