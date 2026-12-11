<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<section class="block" id="catalog">
<h2>Пошив спортивной одежды</h2>
<div class="filters">
<button type="button" class="filter" aria-pressed="true">Все</button>
<button type="button" class="filter" aria-pressed="false">Футбол</button>
<button type="button" class="filter" aria-pressed="false">Хоккей</button>
<button type="button" class="filter" aria-pressed="false">Баскетбол</button>
<button type="button" class="filter" aria-pressed="false">Волейбол</button>
<button type="button" class="filter" aria-pressed="false">Тренировка</button>
<button type="button" class="filter" aria-pressed="false">Мерч</button></div>
<div class="products">
<?php $APPLICATION->IncludeComponent("bitrix:news.list", "apix", [
    "IBLOCK_TYPE" => "apix", "IBLOCK_ID" => (string)\Bitrix\Main\Config\Option::get("main", "apix_catalog_id"),
    "NEWS_COUNT" => 100, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC",
    "FIELD_CODE" => ["CODE", "PREVIEW_PICTURE", "DETAIL_PICTURE"], "PROPERTY_CODE" => ["SPORT", "CAPTION"],
    "SET_TITLE" => "N", "SET_BROWSER_TITLE" => "N", "SET_META_DESCRIPTION" => "N", "SET_META_KEYWORDS" => "N",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N", "CACHE_TYPE" => "A", "CACHE_TIME" => 3600, "CACHE_GROUPS" => "Y",
    "DISPLAY_BOTTOM_PAGER" => "N", "APIX_KIND" => "catalog"
], false); ?></div>
<div class="assort-box">
<div class="assort-head">
<div><small>Полный ассортимент</small>
<h3>Все направления пошива</h3></div>
<p>Шьём по вашим лекалам или подбираем готовую посадку</p></div>
<div class="assort-list"><a href="/catalog/vetrovki/">Ветровки</a><a href="/catalog/longslivy/">Лонгсливы</a><a href="/catalog/bombery/">Бомберы</a><a href="/catalog/anoraki/">Анораки</a><a href="/catalog/promo/">Промоодежда</a><a href="/catalog/merch/">Мерч</a><a href="/catalog/uniform/">Униформа</a><a href="/catalog/shorts/">Шорты</a><a href="/catalog/getry/">Гетры</a><a href="/catalog/olimpiyki/">Олимпийки</a><a href="/catalog/shtany/">Штаны</a><a href="/catalog/kurtki/">Куртки</a><a href="/catalog/futbolki/">Футболки</a><a href="/catalog/tolstovki/">Толстовки</a><a href="/catalog/hudi/">Худи</a><a href="/catalog/dzhoggery/">Джоггеры</a><a href="/catalog/svitshoty/">Свитшоты</a></div></div></section>
