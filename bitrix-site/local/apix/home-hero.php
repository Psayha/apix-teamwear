<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
// Full-size originals are retained for the lightbox. A replacement in Bitrix takes priority.
function apixWallSet(string $code): string {
    $large=$code==='basketball';
    $id=apixBlocks()[$code]['IMAGE'] ?? 0;
    $file=$id ? CFile::GetFileArray($id) : false;
    $sources=[];
    if ($file) {
        foreach ($large ? [480,720,960] : [384,764] as $width) {
            if ($width >= (int)$file['WIDTH']) {
                if ($file['WIDTH']>0) $sources[(int)$file['WIDTH']]=$file['SRC'];
                break;
            }
            $thumb=CFile::ResizeImageGet($file,['width'=>$width,'height'=>$width*3],BX_RESIZE_IMAGE_PROPORTIONAL,true,false,false,78);
            if (!empty($thumb['width']) && !empty($thumb['src'])) $sources[(int)$thumb['width']]=$thumb['src'];
        }
    } else {
        $wall=SITE_TEMPLATE_PATH.'/assets/team-wall/';
        if ($large) {
            foreach ([480,720,960] as $width) $sources[$width]=$wall.'compact/basketball-'.$width.'.webp';
        } else {
            $sources[384]=$wall.'compact/'.$code.'.webp';
            $sources[$code==='tunnel'?1400:764]=$wall.$code.'.webp';
        }
    }
    $set=[];
    foreach ($sources as $w=>$url) $set[]=$url.' '.$w.'w';
    return htmlspecialcharsbx(implode(', ',$set));
}
$wallLeadSet=apixWallSet('basketball');
$wallLeadSizes='(max-width:780px) 94vw, min(34vw, 500px)';
if ($wallLeadSet) $APPLICATION->AddHeadString('<link rel="preload" as="image" imagesrcset="'.$wallLeadSet.'" imagesizes="'.$wallLeadSizes.'" fetchpriority="high">',true);
?>
<section class="hero">
<div class="copy"<?=apixBlockArea('hero','Изменить первый экран')?>>
<h1 class="topic"><?=apixCopy('hero')?></h1>
<div class="slogan"><?php foreach (preg_split('/\R/u',apixCopy('hero','SLOGAN')) as $i=>$line) {
    if ($i) echo '<br>';
    echo $i===1?'<em>'.$line.'</em>':$line;
} ?></div>
<p><?=apixCopy('hero','COPY')?></p>
<div class="actions"><a class="btn" href="/#contact"><?=apixCopy('hero','CTA')?></a><a class="ul" href="/catalog/"><?=apixCopy('hero','SECONDARY')?></a></div>
</div>
<div class="wall" id="gallery" aria-label="Иллюстративные образы экипировки">
<?php foreach (['basketball','football','hockey','training','volleyball'] as $code):
    $isLead=$code==='basketball';
    $wallSet=$isLead ? $wallLeadSet : apixWallSet($code);
    $wallSizes=$isLead ? $wallLeadSizes : '(max-width:780px) 46vw, '.($code==='volleyball'?'min(34vw, 500px)':'min(17vw, 250px)');
    if ($code==='volleyball') apixEditArea('apix_volleyball','blocks',apixBlocks()['tunnel']['ID'] ?? 0,'Сменное фото'); ?>
<button class="tile"<?=apixBlockArea($code,'Фото и подпись')?><?php if ($code==='volleyball'): ?>
    data-next-photo="<?=apixPhoto('tunnel','/assets/team-wall/tunnel.webp')?>" data-next-set="<?=apixWallSet('tunnel')?>" data-next-label="<?=apixCopy('tunnel')?>"
<?php endif; ?>><img src="<?=apixPhoto($code,'/assets/team-wall/'.$code.'.webp')?>"<?php if ($wallSet): ?> srcset="<?=$wallSet?>" sizes="<?=$wallSizes?>"<?php endif; ?>
    <?=$isLead?'fetchpriority="high"':'fetchpriority="low" decoding="async"'?> alt=""><span class="tag"><?=apixCopy($code)?></span></button>
<?php endforeach; ?>
</div></section>
