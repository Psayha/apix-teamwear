<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<section class="block" id="catalog">
<?php if ($homePages['clothes']):
require_once __DIR__.'/collection-media.php';
$GLOBALS['apixHomeClothesFilter']=['PROPERTY_PAGES'=>array_keys($homePages['clothes'])]; ?>
<h2<?=apixBlockArea('clothes','Заголовок и кнопка')?>><?=apixBlockHeading('clothes')?></h2>
<?php if (array_keys($homePages['sport'])!==array_keys($homePages['clothes'])): ?>
<div class="filters">
<button type="button" class="filter" aria-pressed="true">Все</button>
<?php foreach ($homePages['clothes'] as $pageId=>$entry): ?><button type="button" class="filter" data-page="<?= (int)$pageId ?>" aria-pressed="false"><?= apixHomePageName($entry) ?></button><?php endforeach; ?></div>
<?php endif; ?>
<div class="products">
<?php $APPLICATION->IncludeComponent("bitrix:news.list", "apix", [
    "IBLOCK_TYPE" => "apix", "IBLOCK_ID" => (string)\Bitrix\Main\Config\Option::get("main", "apix_catalog_id"),
    "FILTER_NAME"=>"apixHomeClothesFilter", "CACHE_FILTER"=>"Y", "NEWS_COUNT" => 5, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC",
    "FIELD_CODE" => ["CODE", "PREVIEW_PICTURE", "DETAIL_PICTURE"], "PROPERTY_CODE" => ["SPORT", "CAPTION", "PAGES"],
    "SET_TITLE" => "N", "SET_BROWSER_TITLE" => "N", "SET_META_DESCRIPTION" => "N", "SET_META_KEYWORDS" => "N",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N", "CACHE_TYPE" => "A", "CACHE_TIME" => 3600, "CACHE_GROUPS" => "Y",
    "DISPLAY_BOTTOM_PAGER" => "N", "APIX_THUMBS" => "Y", "APIX_KIND" => "collection"
], false); ?>
<a href="/catalog/" class="bento-all"><svg viewBox="0 0 32 32" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 3h10v10H3zM19 3h10v10H19zM3 19h10v10H3zM19 19h10v10H19z"/></svg><span><?=preg_replace('/ /','<br>',apixCopy('clothes','CTA'),1)?></span></a></div>
<?php endif; ?>
<?php if ($homePages['directions']): ?><div class="assort-box">
<div class="assort-head"<?=apixBlockArea('directions','Текст направлений')?>>
<div><small><?=apixCopy('directions','SECONDARY')?></small>
<h3><?=apixCopy('directions')?></h3></div>
<p><?=apixCopy('directions','COPY')?></p></div>
<?php require __DIR__.'/directions.php'; ?></div><?php endif; ?></section>
