<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
$groups=[
    ['Верхняя одежда','jacket',['vetrovki','bombery','anoraki','kurtki']],
    ['Для тренировок','training',['longslivy','olimpiyki','shtany','dzhoggery']],
    ['Игровая форма','number',['futbolki','shorts','getry']],
    ['Клубный стиль','hood',['tolstovki','hudi','svitshoty','promo','merch','uniform']],
    ['Другие направления','atelier',[]]
];
foreach ($homePages['directions'] as $entry) {
    foreach ($groups as $i=>$group) {
        if (!$group[2] || in_array($entry['CODE'],$group[2],true)) {
            $groups[$i][3][]=$entry;
            break;
        }
    }
} ?>
<div class="direction-list">
<?php foreach ($groups as $group):
    if (empty($group[3])) continue;
    [$title,$photo,,$entries]=$group; ?>
    <div><div class="direction-photo"><img loading="lazy" src="<?=SITE_TEMPLATE_PATH?>/team-wall/media/<?=$photo?>.webp" width="360" height="160" alt=""><h4><?=$title?></h4></div>
        <?php foreach ($entries as $entry): ?><a href="<?=apixHomePageUrl($entry)?>"><?=apixHomePageName($entry)?></a><?php endforeach; ?>
    </div>
<?php endforeach; ?>
</div>
