<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$groups=[
    ['jacket',['vetrovki','bombery','anoraki','kurtki']],
    ['training',['longslivy','olimpiyki','shtany','dzhoggery']],
    ['number',['futbolki','shorts','getry']],
    ['hood',['tolstovki','hudi','svitshoty','promo','merch','uniform']],
    ['atelier',[]]
];
foreach ($homePages['directions'] as $entry) {
    foreach ($groups as $i=>$group) {
        if (!$group[1] || in_array($entry['CODE'],$group[1],true)) {
            $groups[$i][2][]=$entry;
            break;
        }
    }
} ?>
<div class="direction-list">
<?php foreach ($groups as $group):
    if (empty($group[2])) continue;
    [$photo,,$entries]=$group;
    $slot='group_'.$photo; ?>
    <div><div class="direction-photo"<?=apixBlockArea($slot,'Фото и заголовок')?>><img loading="lazy" src="<?=apixPhoto($slot,'/team-wall/media/'.$photo.'.webp')?>" width="360" height="160" alt=""><h4><?=apixCopy($slot)?></h4></div>
        <?php foreach ($entries as $entry): ?><a<?=apixDirectionArea($entry,'direction')?> href="<?=apixHomePageUrl($entry)?>"><?=apixHomePageName($entry)?></a><?php endforeach; ?>
    </div>
<?php endforeach; ?>
</div>
