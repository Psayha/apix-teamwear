<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$isHockey=$kind==='product' && $slug==='hockey';
$points=[];
$colors=[];
foreach ($entry['V2_POINTS'] ?? [] as [$description,$hint]) {
    [$label,$x,$y]=array_pad(explode('|',$description,3),3,'');
    if ($label!=='') $points[]=[$label,$hint,is_numeric($x)?(float)$x:-1,is_numeric($y)?(float)$y:-1];
}
foreach ($entry['V2_COLORS'] ?? [] as [$label,$hex]) {
    if (preg_match('/^#[a-f0-9]{6}$/iD',$hex)) $colors[$label]=$hex;
}
$showSketch=$isHockey && $colors;
$mapped=!empty($entry['V2_PHOTO_ID']) && $entry['V2_PHOTO_ID']==$entry['PREVIEW_PICTURE'];
$modelHeading=$kind==='product'?$title:$entry['NAME'];
$suffix=$kind==='product' && str_ends_with($modelHeading,' на заказ')?' на заказ':'';
if ($suffix) $modelHeading=substr($modelHeading,0,-strlen($suffix));
if ($kind==='product') {
    apixEditArea('product-top','catalog',(int)$entry['ID'],'Изменить изделие, заголовок и категории');
    apixEditArea('product-specs','catalog',(int)$entry['ID'],'Изменить характеристики и замеры');
    apixEditArea('faq','catalog',(int)$entry['ID'],'Изменить вопросы и ответы');
} elseif ($kind==='cases') {
    apixEditArea('case-top','cases',(int)$entry['ID'],'Изменить фото, подпись и задачу');
    apixEditArea('case-result','cases',(int)$entry['ID'],'Изменить результат работы');
    apixEditArea('faq','cases',(int)$entry['ID'],'Изменить вопросы и ответы');
}
?>
<?php if ($kind==='product' && $parentWarning): ?>
    <p role="status">В карточке изделия выберите «Основную категорию» из опубликованных разделов поля «Показывать на страницах». Сейчас для возврата выбран раздел «<?=htmlspecialcharsbx($branch['label'] ?? 'Каталог')?>».</p>
<?php endif; ?>
<section class="model-top" id="<?=$kind==='product'?'product-top':'case-top'?>">
    <div class="model-gallery">
        <?php collectionMedia($entry,'',true,$isHockey || $slug==='ice'); ?>
        <?php if ($points): ?>
        <div class="point-tabs">
            <?php foreach ($points as $index=>[$label,$hint,$x,$y]): ?>
            <button type="button" aria-pressed="<?=$index?'false':'true'?>" data-point="<?=$index?>" data-x="<?=$mapped?$x:-1?>" data-y="<?=$y?>" data-hint="<?=htmlspecialcharsbx($hint)?>"><?=htmlspecialcharsbx($label)?></button>
            <?php endforeach; ?>
        </div>
        <p class="point-text" aria-live="polite"><?=htmlspecialcharsbx($points[0][1])?></p>
        <?php endif; ?>
    </div>
    <div class="model-intro">
        <div class="eyebrow"><?=htmlspecialcharsbx(implode(' · ',(array)$entry['SPORT']))?> / <?=$kind==='cases'?htmlspecialcharsbx(($entry['CASE_LABEL'] ?? '') ?: 'Разбор дизайна'):'Командная форма'?></div>
        <h1><?=htmlspecialcharsbx($modelHeading)?><?php if ($suffix): ?> <em>на заказ</em><?php endif; ?></h1>
        <p class="collection-intro"><?=htmlspecialcharsbx($entry['V2_ANSWER'] ?: $description)?></p>
        <?php if ($kind==='product'): ?>
        <dl class="model-facts">
            <div><dt>Для расчёта</dt><dd>Количество игроков и дата матча, если она известна.</dd></div>
            <div><dt>Для дозаказа</dt><dd><?=htmlspecialcharsbx($entry['V2_REORDER'] ?: 'Прикрепите фото прежней формы, чтобы мы сверили рисунок и ткань.')?></dd></div>
        </dl>
        <?php endif; ?>
        <div class="model-actions">
            <?php collectionCTA($cta,$kind==='cases'?'Кейс':'Первый экран',$entry,$kind); ?>
            <?php if ($showSketch): ?><a href="#try" class="text-action">Примерить номер</a><?php endif; ?>
            <?php if ($kind==='product' && isset(apixGuideLinks()['/sizes/'])): ?>
                <a class="text-action" href="/sizes/"><?=htmlspecialcharsbx(apixGuideLinks()['/sizes/'])?></a>
            <?php endif; ?>
            <?php if ($kind==='cases' && preg_match('~^/product/[a-z0-9-]+/$~D',$related)): ?>
                <a class="text-action" href="<?=htmlspecialcharsbx($related)?>">Посмотреть изделие</a>
            <?php endif; ?>
        </div>
        <p class="model-note">Можно начать с телефона. Детали уточнит менеджер.</p>
    </div>
</section>
<?php if ($entry['DETAIL_TEXT']): ?><div class="model-description"><?=$entry['DETAIL_TEXT']?></div><?php endif; ?>
<?php if ($kind==='cases') {
    $facts=[];
    foreach (['CASE_TASK'=>'Задача команды','CASE_LIMIT'=>'Ограничения','CASE_SOLUTION'=>'Что сделали','CASE_RESULT'=>'Что получила команда'] as $field=>$label) {
        $text=trim((string)($entry[$field] ?? ''));
        if ($text!=='') $facts[$label]=$text;
    }
    if ($facts): ?>
        <dl class="model-specs" id="case-result">
        <?php foreach ($facts as $label=>$text): ?>
            <div><dt><?=$label?></dt><dd><?=nl2br(htmlspecialcharsbx($text))?></dd></div>
        <?php endforeach; ?>
        </dl>
    <?php endif;
    if (!empty($entry['V2_PERIOD'])) echo '<p>Срок изготовления — '.htmlspecialcharsbx($entry['V2_PERIOD']).'</p>';
    collectionEstimate($entry,$cases,true);
    return;
}
$specs=[];
foreach (['V2_FIT'=>'Посадка','V2_OPTIONS'=>'Варианты','V2_PRINT'=>'Нанесение','V2_COMPOSITION'=>'Комплектация','V2_FABRIC'=>'Ткань','V2_MEASURE'=>'Замеры'] as $key=>$label) {
    $text=trim((string)($entry[$key] ?? ''));
    if ($text!=='') $specs[$label]=$text;
}
if ($specs): ?>
<dl class="model-specs" id="product-specs">
<?php foreach ($specs as $label=>$text): ?>
    <div><dt><?=$label?></dt><dd><?=htmlspecialcharsbx($text)?></dd></div>
<?php endforeach; ?>
</dl>
<?php endif; ?>
<?php if ($showSketch) require __DIR__.'/jersey.php'; ?>
<?php if ($work): collectionWork($work);
elseif (isset($tree['paths'][$related])): ?>
    <a class="text-action" href="<?=htmlspecialcharsbx($related)?>">Посмотреть направление</a>
<?php endif; ?>
<section class="collection-call" data-stage="price">
    <div><?php if (!collectionEstimate($entry,$cases)): ?><h2>Что входит в стоимость?</h2>
    <p>На цену влияют ткань, крой, нанесение и количество изделий. Укажите тираж и город, чтобы получить расчёт на игрока и на всю команду с учётом доставки.</p><?php endif; ?>
    <a class="text-action" href="/prices/">Сравнить комплекты</a></div>
    <?php collectionCTA('Узнать цену и срок','Стоимость',$entry); ?>
</section>
