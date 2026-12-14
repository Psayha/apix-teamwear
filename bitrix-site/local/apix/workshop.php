<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
require_once __DIR__.'/home-thumbs.php';
apixEditStatic('home','Главная и реквизиты');
apixHomeArea('factory','Производство, ткани и услуги');
?>
<section class="block" id="factory">
<h2><?=apixSetting('FACTORY_TITLE')?></h2>
<div class="factorygrid">
    <div><p><?=apixSetting('FACTORY_LEAD')?></p><dl class="spec-grid">
        <?php foreach (apixPairs('FACTORY_INFO') as [$name,$body]): ?>
        <div><dt><?=htmlspecialcharsbx($name)?></dt><dd><?=htmlspecialcharsbx($body)?></dd></div>
        <?php endforeach; ?>
    </dl></div>
    <div class="atelier">
        <?php foreach (['FACTORY_PHOTO'=>['atelier','Пошив игровой формы'],'PRINT_PHOTO'=>['number','Номер на ткани']] as $field=>[$file,$alt]):
            $id=(int)(apixStatic()[$field] ?? 0);
            $picture=($id?CFile::GetFileArray($id):false) ?: 0;
            [$w,$h]=$picture?[$picture['WIDTH'],$picture['HEIGHT']]:($file==='atelier'?[1200,800]:[347,319]);
            $sizes=$file==='atelier'?'(max-width:650px) 82vw, min(42vw, 640px)':'(max-width:650px) 36vw, min(18vw, 280px)'; ?>
            <img <?=apixThumb($picture,$sizes,'/team-wall/media/'.$file.'.webp')?> alt="<?=$alt?>" loading="lazy" width="<?=(int)$w?>" height="<?=(int)$h?>">
        <?php endforeach; ?>
    </div>
</div>
<div class="fabric-grid">
    <?php foreach (apixPairs('FABRICS') as [$name,$body]): ?><div><b><?=htmlspecialcharsbx($name)?></b><span><?=htmlspecialcharsbx($body)?></span></div><?php endforeach; ?>
</div>
<div class="services" aria-label="Услуги производства">
    <?php foreach (apixPairs('SEWING_SERVICES') as $i=>[$name,$body]):
        $destination=apixGuidePages()[apixStatic()['SERVICE_PAGE_'.($i+1)] ?? 0] ?? null; ?>
        <article<?=$i===1?' id="brands"':''?>><h2><?=htmlspecialcharsbx($name)?></h2>
        <p><?=htmlspecialcharsbx($body)?></p>
        <?php if ($destination): ?><a class="ul" href="<?=htmlspecialcharsbx($destination['url'])?>">Подробнее</a>
        <?php else: ?><a class="ul" href="/#contact" data-request="<?=htmlspecialcharsbx($name)?>">Обсудить заказ</a><?php endif; ?></article>
    <?php endforeach; ?>
</div></section>
