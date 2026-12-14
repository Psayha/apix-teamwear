<?php
use Bitrix\Main\Config\Option;
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;

function apixFaq($block, $element, $staticCode = '', $property='FAQ') {
    if (!$element) {
        $block=(int)Option::get('main','apix_static_id');
        if (!$block) return;
        $page=CIBlockElement::GetList([],['IBLOCK_ID'=>$block,'=CODE'=>$staticCode,'ACTIVE'=>'Y','CHECK_PERMISSIONS'=>'Y'],false,false,['ID'])->Fetch();
        if (!$page) return;
        $element=$page['ID'];
    }
    $rows=CIBlockElement::GetProperty($block,$element,['sort'=>'asc','id'=>'asc'],['CODE'=>$property]);
    $pairs=[];
    while ($row=$rows->Fetch()) {
        if (trim((string)$row['DESCRIPTION'])!=='' && trim((string)$row['VALUE'])!=='') $pairs[]=$row;
    }
    if (!$pairs && $property==='V2_FAQ') return apixFaq($block,$element,$staticCode);
    if (!$pairs) return;
    if ($staticCode==='home') apixHomeArea('faq','Вопросы и ответы');
?>
<section class="block" id="faq"><div class="faq-lead"><h2<?= $staticCode==='home'?apixBlockArea('faq','Заголовок и кнопка','apix_faq_heading'):'' ?>><?= $staticCode==='home'?apixCopy('faq'):'Вопросы' ?></h2>
<a class="outline" href="/#contact" data-request="Вопрос по пошиву формы"><?= $staticCode==='home'?apixCopy('faq','CTA'):'Задать свой вопрос' ?></a></div>
<div class="faqs"><?php foreach ($pairs as $index=>$pair): ?>
<details<?=!$index?' open':''?>><summary><?=htmlspecialcharsbx($pair['DESCRIPTION'])?></summary><p><?=nl2br(htmlspecialcharsbx($pair['VALUE']))?><?php
    if ($staticCode==='product' && preg_match('/турнир|успеем|срок/iu',$pair['DESCRIPTION'])): ?>
        <br><a class="text-action" href="/#contact" data-origin="Вопросы">Проверить срок к дате</a>
    <?php endif; ?></p></details>
<?php endforeach; ?></div></section>
<?php }
