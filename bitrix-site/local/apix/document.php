<?php
if (!isset($apixDocument)) exit;
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';
if (!($doc=apixStatic($apixDocument))) {
    require __DIR__.'/not-found.php';
} else {
    $APPLICATION->SetTitle($doc['NAME']);
    $APPLICATION->SetPageProperty('robots','noindex, follow');
    $draft = apixSetting('LEGAL_NOTE');
    apixEditStatic($apixDocument,'Редактировать документ');
    apixEditStatic('home','Реквизиты APIX');
    ?>
    <div class="apix-page"><div class="crumb"><a href="/">Главная</a> / <?=htmlspecialcharsbx($doc['NAME'])?></div>
    <div class="collection legal-page"><h1><?=htmlspecialcharsbx($doc['NAME'])?></h1>
    <?php if ($draft): ?><p class="draft">Документ на согласовании. Реквизиты оператора уточняются.</p><?php endif; ?>
    <?php foreach (preg_split('/\R\s*\R/u',trim($doc['TEXT'])) as $section):
        [$heading,$text]=array_pad(preg_split('/\R/u',$section,2),2,''); ?>
        <h2><?=htmlspecialcharsbx($heading)?></h2><p><?=nl2br(htmlspecialcharsbx($text))?></p>
    <?php endforeach; ?>
    <h2>Сведения об операторе</h2>
    <?php if (!$draft): ?>
    <p><?=apixSetting('OPERATOR')?><br><?=apixSetting('REG_NUMBER')?><br><?=apixSetting('LEGAL_ADDRESS')?><br><?=apixSetting('LEGAL_EMAIL')?><br><?=apixSetting('OFFICE_HOURS')?></p>
    <?php else: ?>
    <p>APIX · apixsport.ru. По вопросам обработки данных и отзыва согласия свяжитесь с производством по телефону.</p>
    <?php endif; ?>
    <p>Производство — <?=apixSetting('WORK_ADDRESS')?>. Телефон <a href="tel:+79373888933">+7 (937) 388-89-33</a>.</p>
    <?php if ($apixDocument==='cookies'): ?><button class="btn" data-privacy-settings>Настроить cookie</button><?php endif; ?>
    </div></div>
<?php }
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
