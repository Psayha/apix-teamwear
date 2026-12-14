<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$address=apixStatic()['WORK_ADDRESS'] ?? '';
$widget=trim(apixStatic()['MAP_URL'] ?? '');
if (preg_match('~<iframe\b[^>]*\ssrc\s*=\s*(["\x27])([^"\x27]+)\1~i',$widget,$m)) $widget=html_entity_decode($m[2],ENT_QUOTES,'UTF-8');
if (!preg_match('~^https://(?:www\.)?yandex\.ru/map-widget/v1/\?[^\s<>"\x27]+$~D',$widget)) $widget='';
if (!$address) return;
apixHomeArea('workshop','Адрес и карта');
?>
<section class="block workshop-location" <?=apixBlockArea('address','Текст блока','workshop')?>>
    <div><h2><?=apixCopy('address')?></h2>
    <address><?=htmlspecialcharsbx($address)?></address>
    <a href="tel:<?=apixPhone(true)?>"><?=apixPhone()?></a>
    <p><?=apixCopy('address','COPY')?></p>
    <a class="text-action" target="_blank" rel="noopener noreferrer" href="https://yandex.ru/maps/?text=<?=rawurlencode($address)?>"><?=apixCopy('address','CTA')?></a></div>
    <?php if ($widget): ?><div class="map-area" data-widget="<?=htmlspecialcharsbx($widget)?>">
        <div><svg width="40" height="46" viewBox="0 0 40 46" fill="none" aria-hidden="true"><path d="M20 44C12 34 3 26 3 18a17 17 0 1 1 34 0c0 8-9 16-17 26Z" fill="#005947"/><circle cx="20" cy="18" r="6" fill="white"/></svg>
        <button type="button" class="btn" data-choice-map="yes">Загрузить Яндекс Карты</button>
        <small>При загрузке Яндекс получит IP-адрес и данные браузера</small></div>
    </div><?php endif; ?>
</section>
