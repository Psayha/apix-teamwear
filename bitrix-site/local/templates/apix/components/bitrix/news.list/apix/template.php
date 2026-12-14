<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) { die(); }
$this->setFrameMode(true);
if (($arParams['APIX_THUMBS'] ?? '')==='Y') require_once $_SERVER['DOCUMENT_ROOT'].'/local/apix/home-thumbs.php';
foreach ($arResult['ITEMS'] as $item):
    $id = (int)$item['ID'];
    $this->AddEditAction($id, $item['EDIT_LINK'], CIBlock::GetArrayByID($item['IBLOCK_ID'], 'ELEMENT_EDIT'));
    $name = htmlspecialcharsbx($item['~NAME']);
    $sport = htmlspecialcharsbx(implode(' · ', (array)$item['PROPERTIES']['SPORT']['~VALUE']));
    $image = htmlspecialcharsbx($item['PREVIEW_PICTURE']['SRC'] ?? '');
    $href = ($arParams['APIX_KIND'] === 'cases' ? '/cases/' : '/product/').rawurlencode($item['CODE']).'/';
    if ($arParams['APIX_KIND'] === 'price'): ?>
<div><small><?= $sport ?></small><h3><a href="<?= $href ?>"><?= $name ?></a></h3><a class="outline" href="/#contact" data-reference="product:<?= $id ?>" data-sport-request="<?= $sport ?>" data-request="<?= $name ?>">Рассчитать</a></div>
<?php elseif ($arParams['APIX_KIND'] === 'collection'): ?>
<article class="product" id="<?= $this->GetEditAreaId($id) ?>" data-pages="<?= implode(' ',array_map('intval',(array)($item['PROPERTIES']['PAGES']['VALUE'] ?? []))) ?>">
<?php collectionMedia([
    'NAME'=>$item['~NAME'], 'CODE'=>$item['CODE'],
    'PREVIEW_PICTURE'=>(int)($item['PREVIEW_PICTURE']['ID'] ?? 0),
    'DETAIL_PICTURE'=>(int)($item['DETAIL_PICTURE']['ID'] ?? $item['DETAIL_PICTURE'] ?? 0),
    'CAPTION'=>(string)($item['PROPERTIES']['CAPTION']['~VALUE'] ?? '')
], $href, false, $item['CODE']==='hockey', true); ?>
<h3><a href="<?= $href ?>"><?= $name ?></a></h3>
<small><?= $sport ?></small></article>
<?php elseif ($arParams['APIX_KIND'] === 'cases'):
    $thumb=($arParams['APIX_THUMBS'] ?? '')==='Y' && $image
        ? apixThumb((int)$item['PREVIEW_PICTURE']['ID'],'(max-width:650px) 78vw, min(38vw, 520px)')
        : 'src="'.$image.'"'; ?>
<a class="case" id="<?= $this->GetEditAreaId($id) ?>" href="<?= $href ?>"><img <?=$thumb?> alt="<?= $name ?>" loading="lazy" width="640" height="800">
<div><small><?= $sport ?> / <?=htmlspecialcharsbx(($item['PROPERTIES']['CASE_LABEL']['~VALUE'] ?? '') ?: 'Разбор дизайна')?></small><h3><?= $name ?></h3></div></a>
<?php else:
    $caption = htmlspecialcharsbx((string)$item['PROPERTIES']['CAPTION']['~VALUE']);
    $second = CFile::GetPath((int)($item['DETAIL_PICTURE']['ID'] ?? $item['DETAIL_PICTURE'] ?? 0));
?>
<article class="product" id="<?= $this->GetEditAreaId($id) ?>" data-pages="<?= implode(' ',array_map('intval',(array)($item['PROPERTIES']['PAGES']['VALUE'] ?? []))) ?>" data-key="<?= htmlspecialcharsbx($item['CODE']) ?>" data-sport="<?= $sport ?>">
<a href="<?= $href ?>"><div class="photos"><img src="<?= $image ?>" alt="<?= $name ?>" width="640" height="800" loading="lazy"><img src="<?= htmlspecialcharsbx($second ?: $image) ?>" alt="<?= $caption ?>" width="640" height="800" loading="lazy"><small><?= $caption ?></small></div><h3><?= $name ?></h3></a>
<div class="productmeta"><small><?= $sport ?> · на заказ</small><button class="swap" aria-pressed="false" aria-label="Сменить фото: <?= $name ?>">Другой вид</button></div></article>
<?php endif; endforeach; ?>

<?php if (!$arResult['ITEMS']): ?><p>Подберём модель под вашу задачу. <a href="/#contact">Обсудить пошив</a></p><?php endif; ?>
