<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$menu=apixNavigation(); ?>
<footer class="apix-bottom">
<div class="footer-index">
    <div class="footer-id"><a href="/"><img src="<?=SITE_TEMPLATE_PATH?>/assets/apix.svg" alt="APIX" width="105" height="26"></a>
        <a href="tel:+79373888933">+7 (937) 388-89-33</a><span><?=apixSetting('WORK_ADDRESS')?></span>
        <a href="https://vk.ru/apix21">ВКонтакте</a><a href="/#contact" class="btn">Обсудить пошив</a>
    </div>
    <div><b>Компания</b><?php apixNavLinks(apixInfoLinks()); ?></div>
    <div><b>Виды спорта</b><?php apixNavLinks($menu['sports']); ?></div>
    <div class="footer-items"><b><a href="/catalog/">Каталог изделий</a></b><div><?php apixNavLinks($menu['items']); ?></div></div>
</div>
<div class="footer-law"><span>© <?=date('Y')?> APIX</span><?php apixNavLinks(apixDocuments()); ?><button type="button" data-privacy-settings>Настройки cookie</button></div>
</footer>
<aside class="cookie-note" aria-label="Настройки cookie" hidden>
    <strong>Настройки cookie</strong>
    <p>Технические cookie нужны для работы формы. С вашего разрешения загрузим Яндекс Карты. <a href="/cookies/">Подробнее</a></p>
    <div><button type="button" data-choice-map="no">Только необходимые</button><button type="button" class="btn" data-choice-map="yes">Разрешить карту</button></div>
</aside>
