<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$menu=apixNavigation();
apixHomeArea('apix_footer','Контакты и меню'); ?>
<footer class="apix-bottom"<?=apixBlockArea('footer','Тексты подвала')?>>
<div class="footer-index">
    <div class="footer-id"><a href="/"><img src="<?=apixLogo()?>" alt="APIX" width="105" height="26"></a>
        <a href="tel:<?=apixPhone(true)?>"><?=apixPhone()?></a><span><?=apixSetting('WORK_ADDRESS')?></span>
        <a href="<?=apixVk()?>">ВКонтакте</a><a href="/#contact" class="btn"><?=apixCopy('footer','CTA')?></a>
    </div>
    <div><b><?=apixCopy('footer')?></b><?php apixNavLinks(apixInfoLinks()); ?></div>
    <?php foreach ($menu['roots'] as $parent=>$group): ?>
        <div class="footer-branch<?=count($group['children'])>10?' footer-items':''?>">
            <b><?php apixNavLinks([$parent=>$group['title']]); ?></b>
            <div><?php apixNavLinks($group['children']); ?></div>
        </div>
    <?php endforeach; ?>
</div>
<nav class="footer-guides" aria-label="Услуги APIX"><a href="/catalog/">Весь каталог</a><?php apixNavLinks(array_diff_key($menu['guides'],apixInfoLinks())); ?></nav>
<div class="footer-law"><span>© <?=date('Y')?> APIX</span><?php apixNavLinks(apixDocuments()); ?><button type="button" data-privacy-settings><?=apixCopy('cookies')?></button></div>
</footer>
<aside class="cookie-note"<?=apixBlockArea('cookies','Текст уведомления')?> aria-label="<?=apixCopy('cookies')?>" hidden>
    <strong><?=apixCopy('cookies')?></strong>
    <p><?=apixCopy('cookies','COPY')?> <a href="/cookies/">Подробнее</a></p>
    <label class="apix-measure"><input type="checkbox" autocomplete="off" data-apix-measure>
        <span><?=apixSetting('MEASURE_LABEL') ?: 'Учитывать источник перехода и действия на сайте в этой вкладке'?></span></label>
    <div><button type="button" data-choice-map="no"><?=apixCopy('cookies','SECONDARY')?></button><button type="button" class="btn" data-choice-map="yes"><?=apixCopy('cookies','CTA')?></button></div>
</aside>
