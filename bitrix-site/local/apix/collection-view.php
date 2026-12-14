<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
require_once __DIR__.'/faq.php';
$related=$entry['V2_RELATED'];
$links=['/production/'=>'О производстве','/prices/'=>'Комплекты и расчёт','/cases/'=>'Работы APIX','/cases/ice/'=>'Свитер в деталях','/cases/club/'=>'Футболка с орнаментом','/cases/court/'=>'Баскетбол в клубных цветах'];
foreach ($pages as $code=>$row) $links['/catalog/'.$code.'/']=$row['NAME'];
$cta=$entry['V2_ACTION_TEXT'] ?: 'Узнать цену и срок';
?>
<div class="collection" data-kind="<?=$kind?>" data-category="<?= (int)($page['ID'] ?? $primary['ID'] ?? 0) ?>" data-direction="<?=htmlspecialcharsbx($page['NAME'] ?? '')?>">
<?php if ($detail): ?>
    <article class="model-detail detail" data-model-id="<?=(int)$entry['ID']?>">
        <?php require __DIR__.'/collection-detail.php'; ?>
    </article>
<?php else: ?>
    <h1><?=htmlspecialcharsbx($title)?></h1>
    <?php if ($page && $entry['V2_QUESTION']): ?><h2 class="direction-question"><?=htmlspecialcharsbx($entry['V2_QUESTION'])?></h2><?php endif; ?>
    <p class="collection-intro"><?=htmlspecialcharsbx($entry['V2_ANSWER'] ?: $description)?></p>
    <?php if ($kind==='catalog'): ?>
        <?php if (!$page): ?>
            <nav class="tag-groups" aria-label="Разделы каталога">
                <?php
                $directions=['sports'=>[], 'items'=>[]];
                foreach ($pages as $code=>$row) {
                    $group=empty($row['PROPERTY_SPORT_PAGE_VALUE'])?'items':'sports';
                    $directions[$group][$code]=($row['PROPERTY_SHORT_NAME_VALUE'] ?? '') ?: $row['NAME'];
                }
                foreach ($directions as $group=>$choices):
                    if (!$choices) continue;
                    if ($group==='items'): ?>
                        <details class="item-picker"><summary>По типу изделия <span><?=count($choices)?></span></summary>
                    <?php endif; ?>
                    <div class="filters" role="group" aria-label="<?=$group==='items'?'Изделия':'Виды спорта'?>">
                        <?php foreach ($choices as $code=>$label): ?>
                            <a class="filter" href="/catalog/<?=rawurlencode($code)?>/"><?=htmlspecialcharsbx($label)?></a>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($group==='items'): ?></details><?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php endif;
        $models=collectionEntries($catalog,$page?['PROPERTY_PAGES'=>$page['ID']]:[]);
        if ($models): ?>
            <div class="model-grid">
                <?php foreach ($models as $model) collectionTile($model,count($models)===1,$model===reset($models)); ?>
            </div>
            <?php if ($page && count($models)>1): ?>
            <details class="model-compare">
                <summary>Сравнить модели</summary>
                <dl class="model-specs">
                    <?php foreach ($models as $model):
                        $guide=array_filter([$model['V2_FIT'] ?? '',$model['V2_MEASURE'] ?? '',$model['V2_COMPOSITION'] ?? '']);
                        if (!$guide && empty($model['V2_ANSWER'])) continue; ?>
                        <div><dt><a class="text-action" href="/product/<?=rawurlencode($model['CODE'])?>/"><?=htmlspecialcharsbx($model['NAME'])?></a></dt>
                        <dd><?=htmlspecialcharsbx($guide?implode(' ',$guide):$model['V2_ANSWER'])?></dd></div>
                    <?php endforeach; ?>
                </dl>
            </details>
            <?php endif; ?>
        <?php endif;
        if ($page): ?>
            <?php if ($slug==='bombery'): ?>
            <dl class="model-specs"><div><dt>Где будет эмблема?</dt><dd>Отметьте её на фото и укажите ширину. Учтите расстояние до застёжки и кармана.</dd></div>
            <div><dt>Нужны ли разные фамилии?</dt><dd>Если да, подготовьте список с написанием каждой фамилии и размером бомбера.</dd></div></dl>
            <?php endif; ?>
            <section class="collection-call">
                <div><h2><?= $models?'Пошив для команды':'Пошив по вашему образцу' ?></h2>
                <p>Приложите фото или эскиз к заявке. Если уже знаете тираж и дату, укажите их в деталях заказа.</p></div>
                <?php collectionCTA($cta,'Категория'); ?>
            </section>
            <?php if (isset($links[$related])): ?><a class="text-action" href="<?=htmlspecialcharsbx($related)?>"><?=htmlspecialcharsbx($links[$related])?></a><?php endif; ?>
            <?php collectionWork($work); ?>
        <?php endif; ?>
    <?php elseif ($kind==='cases'): ?>
        <div class="model-grid">
        <?php foreach (collectionEntries($cases) as $case):
            $url='/cases/'.rawurlencode($case['CODE']).'/'; ?>
            <article class="model-card">
            <?php collectionMedia($case,$url,false,$case['CODE']==='ice'); ?>
            <div class="model-copy"><h2><a href="<?=$url?>"><?=htmlspecialcharsbx($case['NAME'])?></a></h2>
            <p><?=htmlspecialcharsbx(preg_split('/(?<=\.)\s/u',(string)$case['V2_ANSWER'])[0])?></p>
            <a class="text-action" href="<?=$url?>">Посмотреть работу</a></div></article>
        <?php endforeach; ?>
        </div>
        <?php collectionCTA($cta,'Работы'); ?>
    <?php elseif ($kind==='prices'): ?>
        <?php require __DIR__.'/plans.php'; ?>
        <?php collectionEstimate($entry,$cases); ?>
        <h2>Расчёт по изделию</h2>
        <div class="price-list"><?php apixList($catalog,'price'); ?></div>
    <?php else:
        if ($kind==='production') require __DIR__.'/workshop.php';
        else {
            apixEditStatic('home','Адрес и карта');
            require __DIR__.'/location.php';
            collectionCTA($cta,'Контакты');
        }
        if (isset($links[$related])): ?><a class="text-action" href="<?=htmlspecialcharsbx($related)?>"><?=htmlspecialcharsbx($links[$related])?></a><?php endif;
    endif;
    if (!empty($entry['DETAIL_TEXT'])) echo $entry['DETAIL_TEXT'];
endif;
if (!empty($entry['ID'])) apixFaq($sourceBlock,$entry['ID'],$kind,$kind==='product'?'V2_FAQ':'FAQ');
if ($kind==='product'): ?>
    <section class="collection-total" data-stage="summary">
        <div><h2>Ваш вариант</h2><p aria-live="polite" data-selection><?=htmlspecialcharsbx($entry['NAME'])?></p></div>
        <div class="model-actions"><?php if ($showSketch): ?><a class="text-action" href="#try">Изменить</a><?php endif; ?>
        <?php collectionCTA('Запросить расчёт','Итог',$entry); ?></div>
    </section>
<?php endif; ?>
</div>
