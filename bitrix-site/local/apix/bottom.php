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
    <div><b><?=apixCopy('footer','COPY')?></b><?php apixNavLinks($menu['sports']); ?></div>
    <div class="footer-items"><b><a href="/catalog/"><?=apixCopy('footer','SECONDARY')?></a></b><div><?php apixNavLinks($menu['items']); ?></div></div>
</div>
<?php if ($footerGuides=array_diff_key(apixGuideLinks(),apixInfoLinks())): ?>
<nav class="footer-guides" aria-label="Услуги APIX"><?php apixNavLinks($footerGuides); ?></nav>
<?php endif; ?>
<div class="footer-law"><span>© <?=date('Y')?> APIX</span><?php apixNavLinks(apixDocuments()); ?><button type="button" data-privacy-settings><?=apixCopy('cookies')?></button></div>
</footer>
<aside class="cookie-note"<?=apixBlockArea('cookies','Текст уведомления')?> aria-label="<?=apixCopy('cookies')?>" hidden>
    <strong><?=apixCopy('cookies')?></strong>
    <p><?=apixCopy('cookies','COPY')?> <a href="/cookies/">Подробнее</a></p>
    <div><button type="button" data-choice-map="no"><?=apixCopy('cookies','SECONDARY')?></button><button type="button" class="btn" data-choice-map="yes"><?=apixCopy('cookies','CTA')?></button></div>
</aside>
