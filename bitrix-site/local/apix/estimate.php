<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

// Only published, explicitly approved estimates can appear outside a case.
function collectionEstimate(array $entry,int $cases,bool $onCase=false): bool {
    $id=(int)($entry['V2_ESTIMATE'] ?? 0);
    if (!$id && $onCase) $id=(int)($entry['ID'] ?? 0);
    if (!$id || !$cases) return false;
    $self=$onCase && $id===(int)$entry['ID'];
    $cost=$entry;
    if (!$self) {
        $element=CIBlockElement::GetList([],[
            'IBLOCK_ID'=>$cases,'ID'=>$id,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'
        ],false,false,['ID','IBLOCK_ID','NAME','CODE'])->GetNextElement();
        if (!$element) return false;
        $row=$element->GetFields();
        $cost=['NAME'=>$row['~NAME'],'CODE'=>$row['~CODE']];
        foreach ($element->GetProperties() as $code=>$property) {
            $cost[$code]=$property['~VALUE'] ?? $property['VALUE'];
        }
    }
    $total=str_replace(',', '.', trim((string)($cost['V2_TOTAL'] ?? '')));
    if (($cost['V2_APPROVED'] ?? '')!=='да' || trim((string)($cost['V2_DATE'] ?? ''))===''
        || trim((string)($cost['V2_BUDGET'] ?? ''))===''
        || !preg_match('/^[1-9]\d{0,5}$/D',(string)($cost['V2_QUANTITY'] ?? ''))
        || !preg_match('/^\d{1,12}(?:\.\d{1,2})?$/D',$total) || (float)$total<=0) return false;

    apixEditArea('apix_estimate','cases',$id,'Изменить расчёт');
    ?>
    <div id="apix_estimate">
        <h2>Расчёт на <?= (int)$cost['V2_QUANTITY'] ?> чел.</h2>
        <p><?=htmlspecialcharsbx($cost['V2_DATE'])?><?php if (!$self): ?> · <a class="text-action" href="/cases/<?=rawurlencode($cost['CODE'])?>/"><?=htmlspecialcharsbx($cost['NAME'])?></a><?php endif; ?></p>
        <p><?=nl2br(htmlspecialcharsbx($cost['V2_BUDGET']))?></p>
        <strong>Итого <?=number_format((float)$total,2,',',' ')?> ₽ · в среднем <?=number_format((float)$total/$cost['V2_QUANTITY'],2,',',' ')?> ₽ на игрока</strong>
        <?php if (!empty($cost['CASE_EXTRAS'])): ?><p>Отдельно — <?=nl2br(htmlspecialcharsbx($cost['CASE_EXTRAS']))?></p><?php endif; ?>
    </div>
    <?php
    return true;
}
