<?php
use Bitrix\Main\Config\Option;

if (!defined('APIX_COLLECTION_PREVIEW')) exit;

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
            $row[$key]=$prop['~VALUE'] ?? $prop['VALUE'];
        }
        $items[$row['ID']]=$row;
    }
    return $items;
}

function collectionImage($id, $alt, $eager=false) {
    $file=CFile::GetFileArray((int)$id);
    if (!$file) return;
    $src=htmlspecialcharsbx($file['SRC']);
    $small=CFile::ResizeImageGet($file,['width'=>480,'height'=>720],BX_RESIZE_IMAGE_PROPORTIONAL,true);
    $set='';
    if ($small && (int)$small['width']>0 && $small['width']<$file['WIDTH']) {
        $set=' srcset="'.htmlspecialcharsbx($small['src']).' '.(int)$small['width'].'w, '.$src.' '.(int)$file['WIDTH'].'w" sizes="(max-width: 700px) 94vw, 560px"';
    }
    echo '<img src="'.$src.'"'.$set.' width="'.(int)$file['WIDTH'].'" height="'.(int)$file['HEIGHT'].'" alt="'.htmlspecialcharsbx($alt).'" '.($eager?'fetchpriority="high"':'loading="lazy"').'>';
}

function collectionCTA($label, $origin, $row=[], $type='product') {
    $sport=implode(' · ',array_filter((array)($row['SPORT'] ?? [])));
    $ref=$row ? $type.':'.(int)$row['ID'] : '';
    ?>
    <a class="btn" href="/#contact" data-origin="<?=htmlspecialcharsbx($origin)?>" data-reference="<?=$ref?>"
       data-sport-request="<?=htmlspecialcharsbx($sport)?>" data-request="<?=htmlspecialcharsbx($row['NAME'] ?? '')?>"><?=htmlspecialcharsbx($label)?></a>
    <?php
}

function collectionMedia($row, $path, $eager, $zoom=false) {
    $first=$row['PREVIEW_PICTURE'] ?: $row['DETAIL_PICTURE'];
    if (!$first) return;
    $second=$row['DETAIL_PICTURE'];
    $hasSecond=$second && $first!=$second && CFile::GetPath($first)!==CFile::GetPath($second)
        && !in_array($row['CODE'],['keeper','suit','ice','club','court'],true);
    ?>
    <div class="model-media" data-gallery>
        <?php if ($path): ?><a href="<?=htmlspecialcharsbx($path)?>"><?php endif; ?>
        <div class="model-frame<?= $zoom?' ice-crop':'' ?>">
            <?php collectionImage($first,$row['NAME'],$eager); ?>
            <?php if ($hasSecond) collectionImage($second,$row['CAPTION'] ?: $row['NAME'].' — другой вид'); ?>
        </div>
        <?php if ($path): ?></a><?php endif; ?>
        <?php if ($hasSecond): ?><button type="button" class="view-toggle" aria-pressed="false">Другой вид</button><?php endif; ?>
    </div>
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
            <div class="model-actions"><a class="text-action" href="<?=$url?>">Посмотреть детали</a>
                <?php collectionCTA('Узнать цену и срок','Плитка',$model); ?>
            </div>
        </div>
    </article>
    <?php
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
    if (!empty($entry['V2_WORK'])) $work=collectionEntries($cases,['ID'=>(int)$entry['V2_WORK']])[$entry['V2_WORK']] ?? null;
}
