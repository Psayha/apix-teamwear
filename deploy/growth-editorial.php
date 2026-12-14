<?php
use Bitrix\Main\Config\Option;

if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);

function apixGrowthEditorial(): void {
    if (Option::get('main','apix_growth_editorial_v1')==='Y') return;
    $static=(int)Option::get('main','apix_static_id');
    $blog=(int)Option::get('main','apix_blog_id');
    $cases=(int)Option::get('main','apix_cases_id');
    if (!$static || !$blog || !$cases) throw new RuntimeException('Missing editorial block');

    apixHomeProperty($static,'SIZE_CHART_INFO','Размерная сетка · подпись таблицы',[
        'PROPERTY_TYPE'=>'S','HINT'=>'Назовите модель, единицу измерения и что измеряем — тело или готовое изделие.'
    ]);
    foreach ([
        'POST_AUTHOR'=>'Автор статьи','POST_ROLE'=>'Должность автора',
        'POST_PUBLISHED'=>'Дата публикации','POST_UPDATED'=>'Дата обновления материала'
    ] as $code=>$name) {
        apixHomeProperty($blog,$code,$name,['PROPERTY_TYPE'=>'S',
            'HINT'=>in_array($code,['POST_PUBLISHED','POST_UPDATED'],true)
                ? 'ДД.ММ.ГГГГ. Укажите дату публикации или содержательного обновления без будущих дат.'
                : 'Только согласованные сведения для публикации.']);
    }
    foreach ([
        'CASE_LABEL'=>'Подпись к изображению','CASE_TASK'=>'Задача команды','CASE_LIMIT'=>'Ограничения',
        'CASE_SOLUTION'=>'Что сделали','CASE_RESULT'=>'Что получила команда','CASE_EXTRAS'=>'Что оплачивается отдельно'
    ] as $code=>$name) {
        apixHomeProperty($cases,$code,$name,['PROPERTY_TYPE'=>'S','ROW_COUNT'=>$code==='CASE_LABEL'?1:3,
            'HINT'=>$code==='CASE_LABEL'
                ? 'Оставьте пустым для разбора дизайна. Для сгенерированных изображений укажите «Визуализация». Для фото заказа проверьте разрешение на публикацию.'
                : 'Заполняйте после согласования. Пустое поле не выводится.']);
    }

    // Touch only the matching seed copy. Preserve editor text, SEO overrides and unrelated properties.
    $source=require __DIR__.'/extra-services.php';
    $collection=json_decode(file_get_contents(__DIR__.'/collection.json'),true,512,JSON_THROW_ON_ERROR);
    $answers=[
        'prices'=>'Для расчёта на игрока и на всю команду укажите состав комплекта, тираж, город и места нанесения. Если сравниваете два варианта, отметьте, чем они отличаются. Попросите отдельно указать стоимость подготовки макета и доставки.',
        'production'=>'Шьём форму в Чебоксарах. До пошива согласуем размеры, рисунок, эмблемы и номера. Перед отправкой сверим комплектацию с заказом. Если у игроков разные размеры верха и низа, обсудите с менеджером, как пометить каждую вещь.'
    ];
    $rows=CIBlockElement::GetList([],['IBLOCK_ID'=>$static,'CODE'=>['brands','delivery','sizes','order','prices','production']],false,false,
        ['ID','IBLOCK_ID','CODE','XML_ID','NAME','DETAIL_TEXT','DETAIL_TEXT_TYPE','PROPERTY_SIZE_CHART','PROPERTY_V2_HEADLINE','PROPERTY_V2_QUESTION','PROPERTY_V2_ANSWER']);
    $api=new CIBlockElement;
    while ($row=$rows->Fetch()) {
        $code=$row['CODE'];
        $id=(int)$row['ID'];
        if (isset($answers[$code])) {
            if (($row['PROPERTY_V2_ANSWER_VALUE'] ?? '')===$collection[$code]['ANSWER']) {
                CIBlockElement::SetPropertyValuesEx($id,$static,['V2_ANSWER'=>$answers[$code]]);
            }
            continue;
        }
        if ($row['XML_ID']!=='apix_guide_v1_'.$code) continue;
        $fields=[];
        $props=[];
        $notes=[
            'brands'=>'Откройте «Добавить детали» и перечислите в комментарии модели, цвета и количество вещей. К заявке можно приложить один файл PNG, JPEG или PDF до 5 МБ. Если разбивка по артикулам уже есть в таблице, согласуйте с менеджером, как её передать.',
            'delivery'=>'Если команда уезжает до матча, укажите город и дату отъезда. Согласуйте, с какого дня считается срок пошива, когда партия будет готова в цехе, когда её передадут в доставку и когда вы сможете её получить. Для разных адресов укажите количество комплектов по каждому.',
            'order'=>'Для первой заявки достаточно контакта и примерного количества комплектов. Список игроков с фамилиями и номерами передайте позже по согласованию с менеджером. Если выезжаете на турнир, укажите город и дату, когда форму нужно получить.'
        ];
        if (isset($notes[$code]) && $row['DETAIL_TEXT_TYPE']==='text' && $row['DETAIL_TEXT']===$source[$code]['note']) {
            $fields['DETAIL_TEXT']=$notes[$code];
            $fields['DETAIL_TEXT_TYPE']='text';
        }
        if ($code==='brands' && ($row['PROPERTY_V2_ANSWER_VALUE'] ?? '')===$source[$code]['intro']) {
            $props['V2_ANSWER']='Для первого расчёта перечислите модели, цвета и тираж по каждой позиции. Укажите дату выпуска коллекции. Если уже есть эскиз или фото образца, приложите его к заявке.';
        }
        if ($code==='sizes' && trim((string)($row['PROPERTY_SIZE_CHART_VALUE'] ?? ''))==='') {
            if ($row['NAME']==='Размерная сетка') $fields['NAME']='Как снять мерки';
            if (($row['PROPERTY_V2_HEADLINE_VALUE'] ?? '')==='Размерная сетка спортивной формы и инструкция по замерам — APIX') {
                $props['V2_HEADLINE']='Как снять мерки для спортивной формы — APIX';
            }
            if (($row['PROPERTY_V2_QUESTION_VALUE'] ?? '')==='Как снять мерки') $props['V2_QUESTION']='Какие мерки нужны';
        }
        if ($fields && !$api->Update($id,$fields)) throw new RuntimeException('Cannot update guide');
        if ($props) CIBlockElement::SetPropertyValuesEx($id,$static,$props);
    }

    // The three original articles were added active in deploy/blog.php. Never use a later import/edit time.
    $rows=CIBlockElement::GetList([],['IBLOCK_ID'=>$blog,'CODE'=>['zakaz-formy-dlya-komandy','merki-dlya-formy','proverka-maketa']],false,false,
        ['ID','IBLOCK_ID','CODE','XML_ID','DATE_CREATE','ACTIVE_FROM','ACTIVE','PREVIEW_TEXT','PREVIEW_TEXT_TYPE','PROPERTY_POST_PUBLISHED']);
    while ($row=$rows->Fetch()) {
        if ($row['XML_ID']!=='apix_blog_'.$row['CODE'] || $row['ACTIVE']!=='Y') continue;
        $id=(int)$row['ID'];
        $date=explode(' ',trim((string)(($row['ACTIVE_FROM'] ?? '') ?: $row['DATE_CREATE'])))[0];
        if (empty($row['PROPERTY_POST_PUBLISHED_VALUE']) && preg_match('/^\d{2}\.\d{2}\.\d{4}$/D',$date)) {
            CIBlockElement::SetPropertyValuesEx($id,$blog,['POST_PUBLISHED'=>$date]);
        }
        if ($row['CODE']==='proverka-maketa' && $row['PREVIEW_TEXT_TYPE']==='text'
            && $row['PREVIEW_TEXT']==='Один пропущенный ноль в номере меняет весь вид спины. Что проверить в таблице игроков, на эскизе и в файлах с эмблемами перед печатью.') {
            $fields=[
                'PREVIEW_TEXT'=>'Чтобы номер «09» сохранил первый ноль, задайте столбцу текстовый формат ещё до ввода цифр. Затем сверьте список игроков с макетом и проверьте, как надписи выглядят на разных размерах формы.',
                'PREVIEW_TEXT_TYPE'=>'text'
            ];
            if (!$api->Update($id,$fields)) throw new RuntimeException('Cannot update article');
        }
    }
    foreach ([$static,$blog,$cases] as $block) CIBlock::clearIblockTagCache($block);
    Option::set('main','apix_growth_editorial_v1','Y');
}
