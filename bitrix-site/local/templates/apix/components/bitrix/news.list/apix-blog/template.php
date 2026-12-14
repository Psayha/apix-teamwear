<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$this->setFrameMode(true);
require_once $_SERVER['DOCUMENT_ROOT'].'/local/apix/home-thumbs.php';
?>
<div class="blog-grid">
<?php foreach ($arResult['ITEMS'] as $index=>$item):
    if (!preg_match('/^[a-z0-9-]+$/D',(string)$item['CODE'])) continue;
    $id=(int)$item['ID'];
    $this->AddEditAction($id,$item['EDIT_LINK'],CIBlock::GetArrayByID($item['IBLOCK_ID'],'ELEMENT_EDIT'));
    $image=($item['PREVIEW_PICTURE'] ?? null) ?: ($item['DETAIL_PICTURE'] ?? null);
    $sizes=$index?'auto, (max-width:760px) 94vw, (max-width:1100px) 46vw, 250px':'(max-width:760px) 94vw, min(50vw, 740px)';
    $imageId=(int)(is_array($image)?($image['ID'] ?? 0):$image);
    $attrs=apixThumb($imageId,$sizes,'',$index?[250,480,720]:[400,720,960]);
    $topic=$item['PROPERTIES']['TOPIC']['~VALUE'] ?? '';
    $excerpt=trim(strip_tags((string)$item['~PREVIEW_TEXT']));
    ?>
    <article id="<?=$this->GetEditAreaId($id)?>">
        <a class="blog-card<?= $attrs?' has-photo':'' ?>" href="/blog/<?=rawurlencode($item['CODE'])?>/">
            <?php if ($attrs): ?><img <?=$attrs?> alt="" width="780" height="520" <?=$index?'loading="lazy"':'fetchpriority="high"'?>><?php endif; ?>
            <div>
                <?php if ($topic): ?><div class="eyebrow"><?=htmlspecialcharsbx($topic)?></div><?php endif; ?>
                <h2><?=htmlspecialcharsbx($item['~NAME'])?></h2>
                <?php if ($excerpt): ?><p><?=htmlspecialcharsbx($excerpt)?></p><?php endif; ?>
            </div>
        </a>
    </article>
<?php endforeach; ?>
</div>
<?php if (!$arResult['ITEMS']): ?><p>Статьи готовятся к публикации. <a class="text-action" href="/cases/">Посмотреть работы команд</a></p><?php endif; ?>
<?php if ($arParams['DISPLAY_BOTTOM_PAGER']): ?><?=$arResult['NAV_STRING']?><?php endif; ?>
