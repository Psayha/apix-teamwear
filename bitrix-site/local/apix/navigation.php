<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$apixMenu=apixNavigation(); ?>
<div class="utility-bar"><div><?php apixNavLinks(apixInfoLinks()); ?></div><span>Чебоксары</span><a href="https://vk.ru/apix21">ВКонтакте</a></div>
<header class="apix-header">
    <div class="brand-row">
        <a class="brand-sign" href="/" aria-label="APIX — главная"><img src="<?=SITE_TEMPLATE_PATH?>/assets/apix.svg" alt="APIX" width="116" height="28"><span>Командная<br>экипировка</span></a>
        <button type="button" class="catalog-open" aria-expanded="false" aria-controls="catalog-panel">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 4h16M2 10h16M2 16h11"/></svg>Каталог
        </button>
        <form class="catalog-search" role="search" action="/catalog/">
            <input id="apix-search" type="search" aria-label="Поиск по каталогу" placeholder="Поиск по каталогу" autocomplete="off" maxlength="80" aria-controls="catalog-panel">
            <button aria-label="Найти"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg></button>
        </form>
        <a class="brand-phone" href="tel:+79373888933">+7 (937) 388-89-33</a>
        <a class="btn" href="/#contact">Рассчитать заказ</a>
        <button type="button" class="menu-toggle" aria-controls="home-nav" aria-expanded="false" aria-label="Меню">Меню</button>
    </div>
    <?php if ($apixMenu['row']): ?><nav class="featured-row" aria-label="Популярные направления"><?php apixNavLinks($apixMenu['row']); ?></nav><?php endif; ?>
    <nav id="home-nav" aria-label="О компании"><?php apixNavLinks(apixInfoLinks()); ?><a href="tel:+79373888933">+7 (937) 388-89-33</a><a href="https://vk.ru/apix21">ВКонтакте</a></nav>
    <div class="catalog-panel" id="catalog-panel" hidden>
        <div class="panel-top"><a href="/catalog/">Весь каталог</a><button type="button" aria-label="Закрыть каталог">×</button></div>
        <div class="panel-links"><?php foreach (['sports'=>'По видам спорта','items'=>'По типу изделия','models'=>'Модели'] as $group=>$label): ?>
            <div class="panel-<?=$group?>"><strong><?=$label?></strong><div><?php apixNavLinks($apixMenu[$group]); ?></div></div>
        <?php endforeach; ?></div>
        <p hidden role="status">Ничего не нашли. Попробуйте другое название или откройте весь каталог.</p>
    </div>
</header>
