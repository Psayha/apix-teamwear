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
    <?php if ($apixDocument==='cookies'): ?>
    <h2>Учёт источника заявки</h2>
    <p id="measure-hint"><?=htmlspecialcharsbx(($doc['MEASURE_HINT'] ?? '') ?: 'Если включить учёт, APIX добавит к заявке первую страницу после вашего выбора и тип перехода, например поиск или соцсеть. Действия с каталогом и формой учитываются без содержимого полей и без внешних счётчиков. Выбор действует до закрытия вкладки. Снимите отметку, чтобы прекратить учёт и удалить сведения о переходе в браузере. Это не повлияет на отправку заявки.')?></p>
    <label class="apix-measure"><input type="checkbox" autocomplete="off" data-apix-measure aria-describedby="measure-hint">
        <span><?=apixSetting('MEASURE_LABEL') ?: 'Учитывать источник перехода и действия на сайте в этой вкладке'?></span></label>
    <?php endif; ?>
    <h2>Сведения об операторе</h2>
    <?php if (!$draft): ?>
    <p><?=implode('<br>',array_filter(array_map('apixSetting',['OPERATOR','REG_NUMBER','LEGAL_ADDRESS','LEGAL_EMAIL','OFFICE_HOURS'])))?></p>
    <?php else: ?>
    <p>APIX · apixsport.ru. По вопросам обработки данных и отзыва согласия свяжитесь с производством по телефону.</p>
    <?php endif; ?>
    <p>Телефон производства <a href="tel:<?=apixPhone(true)?>"><?=apixPhone()?></a>.</p>
    <?php if ($apixDocument==='cookies'): ?><button class="btn" data-privacy-settings>Настроить cookie</button><?php endif; ?>
    </div></div>
<?php }
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
