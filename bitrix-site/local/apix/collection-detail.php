<?php
if (!defined('APIX_COLLECTION_PREVIEW')) exit;
$isHockey=$kind==='product' && $slug==='hockey';
$photo=$entry['PREVIEW_PICTURE'];
$points=[
    ['Плечо','Снимайте мерки вместе с защитой. Проверьте ширину плеч и свободу движения, когда руки вытянуты вперёд.'],
    ['Номер','На этом свитере номер повторяется на рукаве. Для команды подготовьте список номеров и отметьте, где их разместить.'],
    ['Эмблема','Прикрепите файл эмблемы и укажите желаемую ширину. На макете проверим её положение на груди.']
];
?>
<section class="model-top">
    <div class="model-gallery">
        <?php collectionMedia($entry,'',true,$isHockey || $slug==='ice'); ?>
        <?php if ($isHockey): ?>
        <div class="point-tabs">
            <?php foreach ($points as $index=>[$label,$hint]): ?>
            <button type="button" aria-pressed="<?=$index?'false':'true'?>" data-point="<?=$index?>" data-hint="<?=htmlspecialcharsbx($hint)?>"><?=$label?></button>
            <?php endforeach; ?>
        </div>
        <p class="point-text" aria-live="polite"><?=$points[0][1]?></p>
        <?php endif; ?>
    </div>
    <div class="model-intro">
        <div class="eyebrow"><?=htmlspecialcharsbx(implode(' · ',(array)$entry['SPORT']))?> / <?=$kind==='cases'?'Работы APIX':'Командная форма'?></div>
        <h1><?=htmlspecialcharsbx($entry['NAME'])?><?php if ($kind==='product'): ?> <em>на заказ</em><?php endif; ?></h1>
        <p class="collection-intro"><?=htmlspecialcharsbx($entry['V2_ANSWER'] ?: $description)?></p>
        <?php if ($kind==='product'): ?>
        <dl class="model-facts">
            <div><dt>Для расчёта</dt><dd>Количество игроков и дата матча, если она известна.</dd></div>
            <div><dt>Для дозаказа</dt><dd><?=htmlspecialcharsbx($entry['V2_REORDER'] ?: 'Прикрепите фото прежней формы, чтобы мы сверили рисунок и ткань.')?></dd></div>
        </dl>
        <?php endif; ?>
        <div class="model-actions">
            <?php collectionCTA($cta,$kind==='cases'?'Кейс':'Первый экран',$entry,$kind); ?>
            <?php if ($isHockey): ?><a href="#try" class="text-action">Примерить номер</a><?php endif; ?>
            <?php if ($kind==='cases' && preg_match('~^/product/[a-z0-9-]+/$~D',$related)): ?>
                <a class="text-action" href="<?=htmlspecialcharsbx($related)?>">Посмотреть изделие</a>
            <?php endif; ?>
        </div>
        <p class="model-note">Можно начать с телефона. Детали уточнит менеджер.</p>
    </div>
</section>
<?php if ($entry['DETAIL_TEXT']): ?><div class="model-description"><?=$entry['DETAIL_TEXT']?></div><?php endif; ?>
<?php if ($kind==='cases') return; ?>
<?php foreach (['V2_FIT'=>'Посадка','V2_PRINT'=>'Нанесение','V2_COMPOSITION'=>'Комплектация','V2_FABRIC'=>'Ткань','V2_MEASURE'=>'Замеры'] as $key=>$label):
    if (empty($entry[$key])) continue; ?>
    <p><strong><?=$label?></strong> <?=htmlspecialcharsbx($entry[$key])?></p>
<?php endforeach; ?>
<?php if ($isHockey) require __DIR__.'/jersey.php'; ?>
<?php if ($work): ?>
<section class="work-sample" data-stage="case">
    <div class="work-photo"><?php collectionImage($work['PREVIEW_PICTURE'],$work['NAME']); ?></div>
    <div><div class="eyebrow">Работа APIX</div><h2><?=htmlspecialcharsbx($work['NAME'])?></h2>
    <p><?=htmlspecialcharsbx($work['V2_ANSWER'])?></p>
    <a class="text-action" href="/cases/<?=rawurlencode($work['CODE'])?>/">Рассмотреть работу</a></div>
</section>
<?php elseif (preg_match('~^/catalog/[a-z0-9-]+/$~D',$related)): ?>
    <a class="text-action" href="<?=htmlspecialcharsbx($related)?>">Посмотреть направление</a>
<?php endif; ?>
<section class="collection-call" data-stage="price">
    <div><h2>Что входит в стоимость?</h2>
    <p>На цену влияют ткань, крой, нанесение и количество изделий. Укажите тираж и город, чтобы получить расчёт на игрока и на всю команду с учётом доставки.</p>
    <a class="text-action" href="/prices/">Сравнить комплекты</a></div>
    <?php collectionCTA('Узнать цену и срок','Стоимость',$entry); ?>
</section>
