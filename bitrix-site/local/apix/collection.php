<?php
use Bitrix\Main\Config\Option;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

function collectionEntries(int $block, array $filter=[]) {
    if (!$block) return [];
    $items=[];
    $rows=CIBlockElement::GetList(['SORT'=>'ASC','ID'=>'ASC'],[
        'IBLOCK_ID'=>$block,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'
    ]+$filter,false,false,['ID','IBLOCK_ID','CODE','NAME','PREVIEW_PICTURE','DETAIL_PICTURE','DETAIL_TEXT','DETAIL_TEXT_TYPE']);
    while ($element=$rows->GetNextElement()) {
        $row=$element->GetFields();
        $row['NAME']=$row['~NAME'];
        foreach ($element->GetProperties() as $key=>$prop) {
            if (in_array($key,['V2_POINTS','V2_COLORS'],true)) {
                $row[$key]=[];
                foreach ((array)($prop['~VALUE'] ?? $prop['VALUE']) as $i=>$value) {
                    $description=trim((string)($prop['~DESCRIPTION'][$i] ?? $prop['DESCRIPTION'][$i] ?? ''));
                    if ($description!=='' && trim((string)$value)!=='') $row[$key][]=[$description,trim($value)];
                }
                continue;
            }
            $row[$key]=$prop['~VALUE'] ?? $prop['VALUE'];
        }
        $items[$row['ID']]=$row;
    }
    return $items;
}

require_once __DIR__.'/collection-media.php';

function collectionCTA($label, $origin, $row=[], $type='product') {
    $sport=implode(' · ',array_filter((array)($row['SPORT'] ?? [])));
    $ref=$row ? $type.':'.(int)$row['ID'] : '';
    ?>
    <a class="btn" href="/#contact" data-origin="<?=htmlspecialcharsbx($origin)?>" data-reference="<?=$ref?>"
       data-sport-request="<?=htmlspecialcharsbx($sport)?>" data-request="<?=htmlspecialcharsbx($row['NAME'] ?? '')?>"><?=htmlspecialcharsbx($label)?></a>
    <?php
}

function collectionTile($model, $wide, $eager) {
    $url='/product/'.rawurlencode($model['CODE']).'/';
    ?>
    <article class="model-card<?= $wide?' model-wide':'' ?>">
        <?php collectionMedia($model,$url,$eager,$model['CODE']==='hockey'); ?>
        <div class="model-copy">
            <div class="eyebrow"><?=htmlspecialcharsbx(implode(' · ',(array)$model['SPORT']))?> / На заказ</div>
            <h2><a href="<?=$url?>"><?=htmlspecialcharsbx($model['NAME'])?></a></h2>
            <p><?=htmlspecialcharsbx($wide?$model['V2_ANSWER']:preg_split('/(?<=\.)\s/u',(string)$model['V2_ANSWER'])[0])?></p>
            <?php if ($wide && !empty($model['V2_MEASURE'])): ?><p class="tile-measure"><strong>Замеры.</strong> <?=htmlspecialcharsbx($model['V2_MEASURE'])?></p><?php endif; ?>
            <div class="model-actions"><a class="text-action" href="<?=$url?>">Посмотреть детали</a>
                <?php collectionCTA('Узнать цену и срок','Плитка',$model); ?>
            </div>
        </div>
    </article>
    <?php
}

function collectionWork($work) {
    if (!$work) return;
    ?>
    <section class="work-sample" data-stage="case">
        <?php if ($work['PREVIEW_PICTURE']): ?><div class="work-photo<?=$work['CODE']==='ice'?' ice-crop':''?>"><?php collectionImage($work['PREVIEW_PICTURE'],$work['V2_ALT'] ?: $work['NAME']); ?></div><?php endif; ?>
        <div><div class="eyebrow">Работа APIX</div><h2><?=htmlspecialcharsbx($work['NAME'])?></h2>
        <p><?=htmlspecialcharsbx($work['V2_ANSWER'])?></p>
        <a class="text-action" href="/cases/<?=rawurlencode($work['CODE'])?>/">Рассмотреть работу</a></div>
    </section>
    <?php
}

function collectionEstimate($entry,$cases) {
    $id=(int)($entry['V2_ESTIMATE'] ?? 0);
    if (!$id) return false;
    $cost=collectionEntries($cases,['ID'=>$id])[$id] ?? [];
    if (($cost['V2_APPROVED'] ?? '')!=='да' || empty($cost['V2_DATE']) || empty($cost['V2_BUDGET'])
        || !preg_match('/^[1-9]\d{0,5}$/D',(string)$cost['V2_QUANTITY']) || !is_numeric($cost['V2_TOTAL']) || $cost['V2_TOTAL']<=0) return false;
    ?>
    <h2>Расчёт на <?= (int)$cost['V2_QUANTITY'] ?> чел.</h2>
    <p><?=htmlspecialcharsbx($cost['V2_DATE'])?> · <a class="text-action" href="/cases/<?=rawurlencode($cost['CODE'])?>/"><?=htmlspecialcharsbx($cost['NAME'])?></a></p>
    <p><?=nl2br(htmlspecialcharsbx($cost['V2_BUDGET']))?></p>
    <strong>Итого <?=number_format($cost['V2_TOTAL'],2,',',' ')?> ₽ · в среднем <?=number_format($cost['V2_TOTAL']/$cost['V2_QUANTITY'],2,',',' ')?> ₽ на игрока</strong>
    <?php
    return true;
}

$staticId=(int)Option::get('main','apix_static_id');
$sourceBlock=$detail?($kind==='cases'?$cases:$catalog):($page?$pagesId:$staticId);
$records=collectionEntries($sourceBlock,['=CODE'=>$slug ?: $kind]);
$entry=reset($records) ?: [];
$entry+=['V2_HEADLINE'=>'','V2_ANSWER'=>'','V2_QUESTION'=>'','V2_RELATED'=>'','V2_ACTION_TEXT'=>''];
if (!empty($entry['ID']) && $APPLICATION->GetShowIncludeAreas()) {
    $panel=CIBlock::GetPanelButtons($sourceBlock,$entry['ID'],0,['SECTION_BUTTONS'=>false,'SESSID'=>false]);
    $editUrl=$panel['edit']['edit_element']['ACTION_URL'] ?? '';
    if ($editUrl) $APPLICATION->AddPanelButton([
        'ID'=>'apix_edit_content','TEXT'=>'Содержание страницы','HREF'=>$editUrl,'MAIN_SORT'=>300,'SORT'=>10
    ]);
}
$primary=null;
$work=null;
if ($kind==='product') {
    if (!empty($entry['V2_PRIMARY_PAGE'])) $primary=collectionEntries($pagesId,['ID'=>(int)$entry['V2_PRIMARY_PAGE']])[$entry['V2_PRIMARY_PAGE']] ?? null;
}
if ($kind==='product' || $page) {
    if (!empty($entry['V2_WORK'])) $work=collectionEntries($cases,['ID'=>(int)$entry['V2_WORK']])[$entry['V2_WORK']] ?? null;
}
