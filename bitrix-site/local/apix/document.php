<?php
if (!isset($apixDocument)) exit;
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';
if (!defined('APIX_COLLECTION_PREVIEW') || !($doc=apixStatic($apixDocument))) {
    require __DIR__.'/not-found.php';
} else {
    $APPLICATION->SetTitle($doc['NAME']);
    $APPLICATION->SetPageProperty('robots','noindex, follow');
    apixEditStatic($apixDocument,'Редактировать документ');
    apixEditStatic('home','Реквизиты APIX');
    ?>
    <div class="apix-page"><div class="crumb"><a href="/">Главная</a> / <?=htmlspecialcharsbx($doc['NAME'])?></div>
    <div class="collection legal-page"><h1><?=htmlspecialcharsbx($doc['NAME'])?></h1>
    <?php if (apixSetting('LEGAL_NOTE')): ?><p class="draft"><?=apixSetting('LEGAL_NOTE')?></p><?php endif; ?>
    <?php foreach (preg_split('/\R\s*\R/u',trim($doc['TEXT'])) as $section):
        [$heading,$text]=array_pad(preg_split('/\R/u',$section,2),2,''); ?>
        <h2><?=htmlspecialcharsbx($heading)?></h2><p><?=nl2br(htmlspecialcharsbx($text))?></p>
    <?php endforeach; ?>
    <h2>Сведения об операторе</h2><p><?=apixSetting('OPERATOR')?><br><?=apixSetting('REG_NUMBER')?><br><?=apixSetting('LEGAL_ADDRESS')?><br><?=apixSetting('LEGAL_EMAIL')?><br><?=apixSetting('OFFICE_HOURS')?></p>
    <p>Производство — <?=apixSetting('WORK_ADDRESS')?>. Телефон <a href="tel:+79373888933">+7 (937) 388-89-33</a>.</p>
    <?php if ($apixDocument==='cookies'): ?><button class="btn" data-privacy-settings>Настроить cookie</button><?php endif; ?>
    </div></div>
<?php }
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
