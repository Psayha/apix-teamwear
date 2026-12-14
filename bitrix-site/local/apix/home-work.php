<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<section class="block" <?=apixBlockArea('work','Заголовок этапов','work')?>>
<h2><?=apixBlockHeading('work')?></h2><ol class="steps">
<li<?=apixBlockArea('step1','Изменить этап')?>><span class="step-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg></span>
<h3><?=apixCopy('step1')?></h3><p><?=apixCopy('step1','COPY')?></p></li>
<li<?=apixBlockArea('step2','Изменить этап')?>><span class="step-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.5 7.5"/></svg></span>
<h3><?=apixCopy('step2')?></h3><p><?=apixCopy('step2','COPY')?></p></li>
<li<?=apixBlockArea('step3','Изменить этап')?>><span class="step-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg></span>
<h3><?=apixCopy('step3')?></h3><p><?=apixCopy('step3','COPY')?></p></li>
<li<?=apixBlockArea('step4','Изменить этап')?>><span class="step-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 19h18M6 15l4-10 4 10M7.5 12h5"/><circle cx="18" cy="9" r="3"/></svg></span>
<h3><?=apixCopy('step4')?></h3><p><?=apixCopy('step4','COPY')?></p></li>
<li<?=apixBlockArea('step5','Изменить этап')?>><span class="step-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></span>
<h3><?=apixCopy('step5')?></h3><p><?=apixCopy('step5','COPY')?></p></li></ol>
<div class="match-banner"<?=apixBlockArea('match','Баннер о сроке')?>>
<div class="match-copy"><span class="match-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/></svg></span>
<div><strong><?=apixCopy('match')?></strong>
<p><?=apixCopy('match','COPY')?></p></div></div><a class="btn" href="/#contact" data-request="Уточнить срок пошива к дате матча"><?=apixCopy('match','CTA')?> <span class="arr">→</span></a></div></section>
