<?php
use Bitrix\Main\Config\Option;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);
if (Option::get('main','apix_model_content_v1') === 'Y') return;
$blocks = [];
foreach (['product'=>'catalog','cases'=>'cases','catalog'=>'pages','static'=>'static'] as $type=>$name) {
    $blocks[$type]=(int)Option::get('main','apix_'.$name.'_id');
    if (!$blocks[$type]) throw new RuntimeException('Missing block '.$type);
    foreach (['SOURCE'=>'Источник сведений','REVIEW'=>'Согласовал, дата проверки'] as $code=>$label) {
        apixHomeProperty($blocks[$type],'V2_'.$code,$label.' (внутреннее поле)',['PROPERTY_TYPE'=>'S']);
    }
}
foreach (['product','cases'] as $type) {
    foreach (['ALT'=>'Описание главного фото','CROP'=>'Центр кадра по вертикали, %','RIGHTS'=>'Права на фото (внутреннее поле)'] as $code=>$label) {
        apixHomeProperty($blocks[$type],'V2_'.$code,$label,['PROPERTY_TYPE'=>'S']);
    }
}
foreach (['cases','catalog'] as $type) {
    apixHomeProperty($blocks[$type],'V2_WORK','Связанная работа',['PROPERTY_TYPE'=>'E','LINK_IBLOCK_ID'=>$blocks['cases'],'USER_TYPE'=>CIBlockPropertyElementList::USER_TYPE]);
}
foreach (['cases','product','static'] as $type) {
    apixHomeProperty($blocks[$type],'V2_ESTIMATE','Согласованный расчёт',['PROPERTY_TYPE'=>'E','LINK_IBLOCK_ID'=>$blocks['cases'],'USER_TYPE'=>CIBlockPropertyElementList::USER_TYPE]);
}
foreach (['QUANTITY'=>'Тираж','PERIOD'=>'Срок и точка отсчёта','DATE'=>'Дата расчёта','BUDGET'=>'Состав, цены, нанесение и доставка','TOTAL'=>'Итог по партии в рублях','APPROVED'=>'Разрешить публикацию расчёта (да)'] as $code=>$label) {
    apixHomeProperty($blocks['cases'],'V2_'.$code,$label,['PROPERTY_TYPE'=>'S','ROW_COUNT'=>$code==='BUDGET'?5:1]);
}
foreach (['OPTIONS'=>'Варианты изделия','PHOTO_ID'=>'ID снимка для меток','COLORS'=>'Цвета эскиза','POINTS'=>'Метки на фото'] as $code=>$label) {
    $multiple=in_array($code,['COLORS','POINTS'],true);
    apixHomeProperty($blocks['product'],'V2_'.$code,$label,['PROPERTY_TYPE'=>'S','MULTIPLE'=>$multiple?'Y':'N','WITH_DESCRIPTION'=>$multiple?'Y':'N',
        'HINT'=>match ($code) {
            'COLORS'=>'В описании название цвета, в значении код #RRGGBB.',
            'POINTS'=>'Описание — название, X и Y через | в процентах исходного кадра. Значение — подсказка.',
            default=>''
        }]);
}
function modelContentEmpty($block,$id,$code) {
    $rows=CIBlockElement::GetProperty($block,$id,['sort'=>'asc','id'=>'asc'],['CODE'=>$code]);
    while ($row=$rows->Fetch()) if (trim((string)$row['VALUE'])!=='') return false;
    return true;
}
$hockeyRow=CIBlockElement::GetList([],['IBLOCK_ID'=>$blocks['product'],'=CODE'=>'hockey'],false,false,['ID','PREVIEW_PICTURE'])->Fetch();
$hockeyId=(int)($hockeyRow['ID'] ?? 0);
// Repair installations where the previous catalog import finished without the FAQ field.
$faqId=apixHomeProperty($blocks['product'],'V2_FAQ','Вопросы второй версии',['PROPERTY_TYPE'=>'S','MULTIPLE'=>'Y','WITH_DESCRIPTION'=>'Y','ROW_COUNT'=>3,'HINT'=>'Описание — вопрос, значение — ответ.']);
if ($hockeyId && modelContentEmpty($blocks['product'],$hockeyId,'V2_FAQ')) {
    $questions=[
        ['DESCRIPTION'=>'Как подобрать размер под защиту?', 'VALUE'=>'Наденьте игровую защиту. Сравните ширину плеч и длину рукава с удобным свитером. Согласуйте с менеджером, где снять мерки для этой модели.'],
        ['DESCRIPTION'=>'Можно ли повторить прошлый дизайн?', 'VALUE'=>'Пришлите фото спереди и со спины, количество новых игроков и нужную дату. Перед дозаказом уточним доступность ткани и возможность повторить рисунок.'],
        ['DESCRIPTION'=>'Как обсудить пошив образца?', 'VALUE'=>'В комментарии укажите размер и что нужно проверить на образце. Менеджер уточнит стоимость и срок до запуска партии.'],
        ['DESCRIPTION'=>'Успеем ли к турниру?', 'VALUE'=>'Укажите день, когда свитеры должны быть у команды, и город. При расчёте срока учтём согласование макета, пошив и доставку.']
    ];
    // Address a single property by ID. Leave all other product properties intact.
    CIBlockElement::SetPropertyValues($hockeyId,$blocks['product'],$questions,$faqId);
    if (modelContentEmpty($blocks['product'],$hockeyId,'V2_FAQ')) {
        $definition=CIBlockProperty::GetByID($faqId,$blocks['product'])->Fetch();
        $row=CIBlockElement::GetProperty($blocks['product'],$hockeyId,['sort'=>'asc'],['ID'=>$faqId])->Fetch();
        fwrite(STDERR, 'APIX FAQ check '.json_encode([
            'matches'=>($definition['CODE'] ?? '')==='V2_FAQ',
            'active'=>$definition['ACTIVE'] ?? null,'multiple'=>$definition['MULTIPLE'] ?? null,
            'row'=>(bool)$row,'saved'=>!empty($row['VALUE'])
        ]).PHP_EOL);
        throw new RuntimeException('FAQ seed did not persist');
    }
}
if ($hockeyId && modelContentEmpty($blocks['product'],$hockeyId,'V2_POINTS')) {
    CIBlockElement::SetPropertyValuesEx($hockeyId,$blocks['product'],[
        'V2_PHOTO_ID'=>$hockeyRow['PREVIEW_PICTURE'],
        'V2_POINTS'=>[
            ['DESCRIPTION'=>'Плечо|42|27','VALUE'=>'Снимайте мерки вместе с защитой. Проверьте ширину плеч и свободу движения, когда руки вытянуты вперёд.'],
            ['DESCRIPTION'=>'Номер|22|41','VALUE'=>'На этом свитере номер повторяется на рукаве. Для команды подготовьте список номеров и отметьте, где их разместить.'],
            ['DESCRIPTION'=>'Эмблема|72|44','VALUE'=>'Прикрепите файл эмблемы и укажите желаемую ширину. На макете проверим её положение на груди.']
        ],
        'V2_COLORS'=>[
            ['DESCRIPTION'=>'Зелёный','VALUE'=>'#115644'],['DESCRIPTION'=>'Синий','VALUE'=>'#214fa4'],
            ['DESCRIPTION'=>'Красный','VALUE'=>'#ac2438'],['DESCRIPTION'=>'Чёрный','VALUE'=>'#242629']
        ]
    ]);
}
$guides=[
    'hockey'=>['Измерьте ширину привычного свитера под проймами и длину рукава. Сверьте посадку поверх защиты.','Отметьте номера на спине и рукаве, укажите место для эмблемы.'],
    'basket'=>['Запишите размеры майки и шорт отдельно. Проверьте глубину проймы и длину шорт в движении.','Отметьте высоту номера и место для названия команды.'],
    'football'=>['Снимите мерки с удобной игровой футболки по плечам, груди и спинке.','Пришлите логотипы клуба и партнёров по отдельности. На фото отметьте их порядок и размер.'],
    'keeper'=>['Примерьте верх с защитой. Проверьте длину рукава, когда руки вытянуты вперёд.','Приложите фото формы полевых игроков, чтобы выбрать контрастное сочетание для вратаря.'],
    'volley'=>['Проверьте длину футболки с поднятыми руками. Укажите размер и номер либеро отдельно.','Приложите палитру основного состава и отметьте контрастный цвет для либеро.'],
    'suit'=>['Укажите ширину куртки по груди, длину рукава и длину брюк по внутреннему шву.','Отметьте место знака клуба относительно молнии и карманов.'],
    'hood'=>['Измерьте длину спинки от горловины и ширину изделия под проймами.','Для надписи на спине отметьте на фото, до какого уровня опускается капюшон.'],
    'jacket'=>['Измерьте обхват груди поверх одежды для разминки. Проверьте длину рукава при согнутом локте.','Покажите на фото, как разместить эмблему относительно молнии и швов.']
];
foreach ($guides as $slug=>[$measure,$print]) {
    $item=CIBlockElement::GetList([],['IBLOCK_ID'=>$blocks['product'],'=CODE'=>$slug],false,false,['ID'])->Fetch();
    if (!$item) continue;
    foreach (['V2_MEASURE'=>$measure,'V2_PRINT'=>$print] as $code=>$value) {
        if (modelContentEmpty($blocks['product'],$item['ID'],$code)) CIBlockElement::SetPropertyValuesEx($item['ID'],$blocks['product'],[$code=>$value]);
    }
}
foreach (['ice'=>'hokkey','court'=>'basketbol','club'=>'futbol'] as $code=>$slug) {
    $case=CIBlockElement::GetList([],['IBLOCK_ID'=>$blocks['cases'],'=CODE'=>$code],false,false,['ID'])->Fetch();
    $category=CIBlockElement::GetList([],['IBLOCK_ID'=>$blocks['catalog'],'=CODE'=>$slug],false,false,['ID'])->Fetch();
    if ($case && $category && modelContentEmpty($blocks['catalog'],$category['ID'],'V2_WORK')) CIBlockElement::SetPropertyValuesEx($category['ID'],$blocks['catalog'],['V2_WORK'=>$case['ID']]);
}
foreach ($blocks as $block) CIBlock::clearIblockTagCache($block);
Option::set('main','apix_model_content_v1','Y');
