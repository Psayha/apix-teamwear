<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$apixMenu=apixNavigation();
apixHomeArea('apix_header','Контакты, логотип и меню');
apixHomeArea('apix_info','Изменить меню'); ?>
<div class="utility-bar" id="apix_info"><div><?php apixNavLinks(apixInfoLinks()); ?></div><span><?=apixCopy('header','COPY')?></span><a href="<?=apixVk()?>">ВКонтакте</a></div>
<header class="apix-header"<?=apixBlockArea('header','Тексты шапки')?>>
    <div class="brand-row">
        <a class="brand-sign" href="/" aria-label="APIX — главная"><img src="<?=apixLogo()?>" alt="APIX" width="116" height="28"><span><?=nl2br(apixCopy('header'))?></span></a>
        <button type="button" class="catalog-open" aria-expanded="false" aria-controls="catalog-panel">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2 4h16M2 10h16M2 16h11"/></svg>Каталог
        </button>
        <form class="catalog-search" role="search" action="/catalog/">
            <input id="apix-search" type="search" aria-label="Поиск по каталогу" placeholder="<?=apixCopy('header','SECONDARY')?>"  autocomplete="off" maxlength="80" aria-controls="catalog-panel">
            <button aria-label="Найти"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg></button>
        </form>
        <a class="brand-phone" href="tel:<?=apixPhone(true)?>"><?=apixPhone()?></a>
        <a class="btn"<?=apixBlockArea('order','Текст формы заявки')?> href="/#contact"><?=apixCopy('header','CTA')?></a>
        <button type="button" class="menu-toggle" aria-controls="home-nav" aria-expanded="false" aria-label="Меню">Меню</button>
    </div>
    <?php if ($apixMenu['row']): ?><nav class="featured-row" aria-label="Популярные направления"><?php apixNavLinks($apixMenu['row']); ?></nav><?php endif; ?>
    <nav id="home-nav" aria-label="О компании"><?php apixNavLinks(apixInfoLinks()); ?><a href="tel:<?=apixPhone(true)?>"><?=apixPhone()?></a><a href="<?=apixVk()?>">ВКонтакте</a></nav>
    <div class="catalog-panel" id="catalog-panel" hidden>
        <div class="panel-top"><a href="/catalog/">Весь каталог</a><button type="button" aria-label="Закрыть каталог">×</button></div>
        <div class="panel-links">
            <?php foreach ($apixMenu['roots'] as $parent=>$group): ?>
                <div class="panel-branch<?=count($group['children'])>10?' panel-items':''?>">
                    <strong><?php apixNavLinks([$parent=>$group['title']]); ?></strong>
                    <div><?php apixNavLinks($group['children']); ?></div>
                </div>
            <?php endforeach; ?>
            <div class="panel-models"><strong>Модели</strong><div><?php apixNavLinks($apixMenu['models']); ?></div></div>
            <?php if ($apixMenu['guides']): ?><div class="panel-guides"><strong>Услуги и материалы</strong><div><?php apixNavLinks($apixMenu['guides']); ?></div></div><?php endif; ?>
        </div>
        <p hidden role="status">Ничего не нашли. Попробуйте другое название или откройте весь каталог.</p>
    </div>
</header>
