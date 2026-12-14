<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit; ?>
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
    if ($code==='volleyball') apixEditArea('apix_volleyball','blocks',apixBlocks()['tunnel']['ID'] ?? 0,'Сменное фото'); ?>
<button class="tile"<?=apixBlockArea($code,'Фото и подпись')?><?php if ($code==='volleyball'): ?>
    data-next-photo="<?=apixPhoto('tunnel','/assets/team-wall/tunnel.webp')?>" data-next-label="<?=apixCopy('tunnel')?>"
<?php endif; ?>><img src="<?=apixPhoto($code,'/assets/team-wall/'.$code.'.webp')?>" alt=""><span class="tag"><?=apixCopy($code)?></span></button>
<?php endforeach; ?>
</div></section>
