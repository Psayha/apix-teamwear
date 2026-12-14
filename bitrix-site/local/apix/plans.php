<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$block=(int)\Bitrix\Main\Config\Option::get('main','apix_plans_id');
if (!$block) return;
require_once __DIR__.'/home-thumbs.php';
apixHomeArea('apix_plans','Заголовок и описание');
apixHomeArea('apix_club','Баннер клуба');
?>
<section class="block" id="prices">
<h2 id="apix_plans"><?=apixSetting('PLANS_TITLE')?></h2>
<p><?=apixSetting('PLANS_LEAD')?></p>
<?php $APPLICATION->IncludeComponent('bitrix:news.list','plans',[
    'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>$block,'NEWS_COUNT'=>100,'SORT_BY1'=>'SORT','SORT_ORDER1'=>'ASC',
    'FIELD_CODE'=>['CODE','PREVIEW_PICTURE','PREVIEW_TEXT'],'PROPERTY_CODE'=>['CONTENTS','PRICE_LABEL'],
    'SET_TITLE'=>'N','INCLUDE_IBLOCK_INTO_CHAIN'=>'N','SET_BROWSER_TITLE'=>'N','SET_META_DESCRIPTION'=>'N','SET_META_KEYWORDS'=>'N',
    'CACHE_TYPE'=>'A','CACHE_TIME'=>3600,'CACHE_GROUPS'=>'Y','DISPLAY_BOTTOM_PAGER'=>'N','APIX_THUMBS'=>'Y'
],false); ?>
<?php
require_once __DIR__.'/estimate.php';
collectionEstimate(($kind ?? '')==='prices' ? $entry : apixStatic('prices'), (int)\Bitrix\Main\Config\Option::get('main','apix_cases_id'));
?>
<?php if (apixSetting('CLUB_TITLE')): ?>
    <div class="club-promo" id="apix_club"><img <?=apixThumb((int)(apixStatic()['CLUB_PHOTO'] ?? 0),'(max-width:740px) 92vw, min(60vw, 920px)','/assets/team-wall/training.webp',[480,768,1024])?> width="800" height="540" loading="lazy" alt="">
        <div><h3><?=apixSetting('CLUB_TITLE')?></h3><p><?=apixSetting('CLUB_TEXT')?></p>
        <a class="btn" href="/#contact" data-origin="Клуб" data-request="Экипировка всего клуба"><?=apixSetting('CLUB_CTA') ?: 'Обсудить заказ'?></a></div>
    </div>
<?php endif; ?>
</section>
