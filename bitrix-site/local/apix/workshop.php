<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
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
            $src=CFile::GetPath((int)(apixStatic()[$field] ?? 0)) ?: SITE_TEMPLATE_PATH.'/team-wall/media/'.$file.'.webp'; ?>
            <img src="<?=htmlspecialcharsbx($src)?>" alt="<?=$alt?>" loading="lazy" width="640" height="800">
        <?php endforeach; ?>
    </div>
</div>
<div class="fabric-grid">
    <?php foreach (apixPairs('FABRICS') as [$name,$body]): ?><div><b><?=htmlspecialcharsbx($name)?></b><span><?=htmlspecialcharsbx($body)?></span></div><?php endforeach; ?>
</div>
<div class="services" aria-label="Услуги производства">
    <?php foreach (apixPairs('SEWING_SERVICES') as $i=>[$name,$body]): ?>
        <article<?=$i===1?' id="brands"':''?>><h2><?=htmlspecialcharsbx($name)?></h2>
        <p><?=htmlspecialcharsbx($body)?></p><a class="ul" href="/#contact" data-request="<?=htmlspecialcharsbx($name)?>">Обсудить заказ</a></article>
    <?php endforeach; ?>
</div></section>
