<?php
use Bitrix\Main\Config\Option;
if (PHP_SAPI !== 'cli' || !defined('B_PROLOG_INCLUDED')) exit(1);

function apixGrowthDirections(): void {
    if (Option::get('main','apix_growth_directions_v1')==='Y') return;
    $pages=(int)Option::get('main','apix_pages_id');
    $static=(int)Option::get('main','apix_static_id');
    $requests=(int)Option::get('main','apix_requests_id');
    if (!$pages || !$static || !$requests) throw new RuntimeException('Missing catalogue or form block');
    foreach (['LANDING'=>'Первая страница визита','CHANNEL'=>'Канал визита'] as $code=>$name) {
        apixHomeProperty($requests,$code,$name,['PROPERTY_TYPE'=>'S']);
    }
    foreach ([
        'home'=>['MEASURE_LABEL','Подпись','Учитывать источник перехода и действия на сайте в этой вкладке'],
        'cookies'=>['MEASURE_HINT','Описание','Если включить учёт, APIX добавит к заявке первую страницу после вашего выбора и тип перехода, например поиск или соцсеть. Действия с каталогом и формой учитываются без содержимого полей и без внешних счётчиков. Выбор действует до закрытия вкладки. Снимите отметку, чтобы прекратить учёт и удалить сведения о переходе в браузере. Это не повлияет на отправку заявки.']
    ] as $slug=>[$code,$label,$value]) {
        apixHomeProperty($static,$code,'Учёт источника • '.$label,['PROPERTY_TYPE'=>'S','ROW_COUNT'=>3]);
        $row=CIBlockElement::GetList([],['IBLOCK_ID'=>$static,'=CODE'=>$slug],false,false,['ID'])->Fetch();
        if ($row && modelContentEmpty($static,$row['ID'],$code)) CIBlockElement::SetPropertyValuesEx($row['ID'],$static,[$code=>$value]);
    }
    $image=['PROPERTY_TYPE'=>'F','FILE_TYPE'=>'jpg,jpeg,png,webp'];
    apixHomeProperty($pages,'LOOK_PHOTO','Первый экран • Фото изделия',$image+[
        'HINT'=>'Загрузите согласованное фото. Оно заменит визуализацию и уберёт её подпись. Лучше всего подходит квадратный кадр.'
    ]);
    apixHomeProperty($pages,'LOOK_ALT','Первый экран • Описание фото',['PROPERTY_TYPE'=>'S','COL_COUNT'=>60]);
    apixHomeProperty($pages,'LOOK_SKETCH','Первый экран • Визуализация',$image+[
        'HINT'=>'Только для иллюстраций. Если нет фото, показывается с подписью «Визуализация». Чтобы скрыть блок с изображением, очистите оба поля файлов.'
    ]);
    apixHomeProperty($pages,'SKETCH_ALT','Первый экран • Описание визуализации',['PROPERTY_TYPE'=>'S','COL_COUNT'=>60]);
    apixHomeProperty($pages,'LOOK_NOTE','Первый экран • Подсказка к расчёту',['PROPERTY_TYPE'=>'S','ROW_COUNT'=>3,'COL_COUNT'=>60]);
    $looks=require __DIR__.'/growth-looks.php';
    $original=json_decode(file_get_contents(__DIR__.'/collection.json'),true,512,JSON_THROW_ON_ERROR);
    $rows=CIBlockElement::GetList([],['IBLOCK_ID'=>$pages,'CODE'=>array_keys($looks)],false,false,
        ['ID','CODE','PROPERTY_LOOK_SKETCH','PROPERTY_LOOK_PHOTO','PROPERTY_SKETCH_ALT','PROPERTY_V2_ANSWER']);
    while ($row=$rows->Fetch()) {
        $key=$row['CODE'];
        if (!isset($looks[$key])) continue;
        $look=$looks[$key];
        $id=(int)$row['ID'];
        $values=[];
        if (str_ends_with($key,'-logo') && modelContentEmpty($pages,$id,'LOOK_NOTE')) {
            $values['LOOK_NOTE']='Уже есть готовые вещи? Укажите материал и приложите фото. Менеджер уточнит, можно ли взять их в работу.';
        }
        if (empty($row['PROPERTY_LOOK_SKETCH_VALUE']) && empty($row['PROPERTY_LOOK_PHOTO_VALUE'])) {
            $file=CFile::MakeFileArray($_SERVER['DOCUMENT_ROOT'].'/local/templates/apix/assets/looks/'.$key.'.webp');
            if (!$file) throw new RuntimeException('Illustration missing');
            $values['LOOK_SKETCH']=$file;
            if (empty($row['PROPERTY_SKETCH_ALT_VALUE'])) $values['SKETCH_ALT']=$look[0];
        }
        if ($key==='kibersport' && $row['PROPERTY_V2_ANSWER_VALUE']===$original['catalog/kibersport']['ANSWER']) {
            $values['V2_ANSWER']='Никнейм обычно размещают на спине, логотипы партнёров — на груди и рукавах. Для первого расчёта укажите количество игроков и ограничения турнира. Написание ников согласуем при подготовке макета.';
        }
        if ($values) CIBlockElement::SetPropertyValuesEx($id,$pages,$values);
        if (isset($values['LOOK_SKETCH']) && modelContentEmpty($pages,$id,'LOOK_SKETCH')) throw new RuntimeException('Illustration not saved');
        if (isset($look[1])) {
            apixSeedPairs($pages,$id,'FAQ','Вопросы и ответы',[['DESCRIPTION'=>$look[1],'VALUE'=>$look[2]]]);
        }
        if ($key==='futbolki-logo' || $key==='bombery-logo') {
            $faq=CIBlockElement::GetProperty($pages,$id,['sort'=>'asc','id'=>'asc'],['CODE'=>'FAQ']);
            $first=$faq->Fetch();
            foreach (require __DIR__.'/print-pages.php' as [$base,,,,$q,$a]) {
                if ($base.'-logo'!==$key || !$first || $first['DESCRIPTION']!==$q || $first['VALUE']!==$a || $faq->Fetch()) continue;
                $answer='Для первой заявки достаточно телефона и количества изделий. Список с фамилиями и номерами передайте позже по согласованию с менеджером. ';
                $answer.=$base==='futbolki'?'При проверке макета сверьте регистр букв и начальные нули в номерах.':'На самой длинной фамилии проверьте отступ от эмблемы и швов.';
                CIBlockElement::SetPropertyValues($id,$pages,[['DESCRIPTION'=>$q,'VALUE'=>$answer]],(int)$first['ID']);
                $saved=CIBlockElement::GetProperty($pages,$id,[],['CODE'=>'FAQ'])->Fetch();
                if (($saved['VALUE'] ?? '')!==$answer) throw new RuntimeException('Print FAQ not saved');
            }
        }
    }
    foreach ([$pages,$static,$requests] as $block) CIBlock::clearIblockTagCache($block);
    Option::set('main','apix_growth_directions_v1','Y');
}
