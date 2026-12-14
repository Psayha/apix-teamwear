<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<section class="block" id="cases">
<h2<?=apixBlockArea('cases','Заголовок кейсов')?>><?=apixCopy('cases')?></h2>
<div class="rail" tabindex="0" role="region" aria-label="Дизайн командной формы"><?php $APPLICATION->IncludeComponent("bitrix:news.list", "apix", [
    "IBLOCK_TYPE" => "apix", "IBLOCK_ID" => (string)\Bitrix\Main\Config\Option::get("main", "apix_cases_id"),
    "NEWS_COUNT" => 100, "SORT_BY1" => "SORT", "SORT_ORDER1" => "ASC",
    "FIELD_CODE" => ["CODE", "PREVIEW_PICTURE", "DETAIL_PICTURE"], "PROPERTY_CODE" => ["SPORT", "CAPTION", "CASE_LABEL"],
    "SET_TITLE" => "N", "SET_BROWSER_TITLE" => "N", "SET_META_DESCRIPTION" => "N", "SET_META_KEYWORDS" => "N",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N", "CACHE_TYPE" => "A", "CACHE_TIME" => 3600, "CACHE_GROUPS" => "Y",
    "DISPLAY_BOTTOM_PAGER" => "N", "APIX_THUMBS" => "Y", "APIX_KIND" => "cases"
], false); ?></div></section>
