<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<?php if ($homePages['sport']): ?>
<section class="sports"><h2<?=apixBlockArea('sports','Заголовок видов спорта')?>><?=apixBlockHeading('sports')?></h2><div class="strip">
<?php foreach ($homePages['sport'] as $entry): ?>
<a class="sportlink"<?=apixDirectionArea($entry,'sport')?> href="<?= apixHomePageUrl($entry) ?>"><?php if ($entry['PREVIEW_PICTURE']): ?><img <?=apixThumb((int)$entry['PREVIEW_PICTURE'],'(max-width:740px) 42vw, (max-width:960px) 24vw, min(18vw, 276px)','',[200,340,520])?> loading="lazy" decoding="async" alt=""><?php elseif ($entry['CODE']==='kibersport'): ?><svg class="pad-icon" viewBox="0 0 48 32" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M14 6h20c5 0 7 4 9 14s-3 12-9 5l-4-4H18l-4 4c-6 7-11 5-9-5s4-14 9-14Z"/><path d="M14 10v10m-5-5h10"/><circle cx="32" cy="12" r="1"/><circle cx="37" cy="17" r="1"/></svg><?php endif; ?><b><?= apixHomePageName($entry) ?></b></a>
<?php endforeach; ?></div></section><?php endif; ?>
