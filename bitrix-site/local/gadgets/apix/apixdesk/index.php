<?php
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true ||
    !defined('ADMIN_SECTION') || ADMIN_SECTION !== true) exit;
global $USER;
if (!$USER || !$USER->IsAuthorized() || !Loader::includeModule('iblock')) return;

$sections = ['catalog'=>'Изделия', 'pages'=>'Страницы каталога', 'cases'=>'Кейсы',
    'plans'=>'Комплекты', 'reviews'=>'Отзывы', 'blocks'=>'Блоки главной', 'static'=>'Страницы и контакты', 'blog'=>'Статьи блога'];
$ids = [];
$canWrite = [];
foreach ($sections + ['requests'=>'Заявки'] as $key=>$name) {
    $id = (int)Option::get('main','apix_'.$key.'_id');
    if (!$id) continue;
    $access = CIBlock::GetPermission($id);
    if ($access < 'R') continue;
    $ids[$key] = $id;
    $canWrite[$key] = $access >= 'W';
}
if (!$ids) return;
$escape = static fn($s)=>htmlspecialcharsbx((string)$s);
$url = static function ($key, $element=null) use ($ids,$escape) {
    $params = ['type'=>'apix','IBLOCK_ID'=>$ids[$key],'lang'=>LANGUAGE_ID,'find_section_section'=>-1];
    if ($key==='pages' && $element===null) {
        $params['find_section_section']=0;
        return '/bitrix/admin/iblock_list_admin.php?'.$escape(http_build_query($params));
    }
    if ($element !== null) $params['ID'] = (int)$element;
    $file = $element === null ? 'iblock_element_admin' : 'iblock_element_edit';
    return '/bitrix/admin/'.$file.'.php?'.$escape(http_build_query($params));
};
$filter = static fn($key)=>['IBLOCK_ID'=>$ids[$key],'CHECK_PERMISSIONS'=>'Y','MIN_PERMISSION'=>'R'];
$count = static fn($key,$where)=>(int)CIBlockElement::GetList([], $filter($key)+$where, []);
$home = isset($ids['static']) ? CIBlockElement::GetList([], $filter('static')+['=CODE'=>'home'],false,
    ['nTopCount'=>1],['ID','PROPERTY_SITE_LOGO','PROPERTY_PUBLIC_PHONE','PROPERTY_WORK_ADDRESS'])->Fetch() : [];
$logo = (int)($home['PROPERTY_SITE_LOGO_VALUE'] ?? 0);
$logoUrl = ($logo ? CFile::GetPath($logo) : '') ?: '/local/templates/apix/assets/apix.svg';
$actions = [
    ['catalog',0,'Добавить изделие','M4 5l5-3c0 4 6 4 6 0l5 3 2 5-4 2v10H6V12l-4-2z'],
    ['pages',0,'Создать страницу каталога','M14 2H4v20h16V8l-6-6z M14 2v6h6 M8 14h8m-4-4v8'],
    ['cases',0,'Добавить кейс','M3 4h18v16H3z M3 17l6-6 4 4 3-3 5 5 M15 8h1'],
    ['blocks',null,'Редактировать главную','M3 3h18v6H3z M3 13h7v8H3z M14 13h7v8h-7z'],
    ['static',(int)($home['ID'] ?? 0),'Изменить контакты','M3 4h18v16H3z M14 10h4m-4 4h4 M5 16q3-5 6 0 M10 9a2 2 0 1 1-4 0 2 2 0 1 1 4 0'],
    ['requests',null,'Все заявки','M3 5h18v14H3z M3 6l9 7 9-7'],
];
$actions = array_filter($actions,static fn($a)=>isset($ids[$a[0]]) && ($a[0]==='requests' || $canWrite[$a[0]])
    && ($a[0]!=='static' || $a[1]));
?>
<link rel="stylesheet" href="/local/gadgets/apix/apixdesk/desk.css?v=<?=filemtime(__DIR__.'/desk.css')?>">
<div class="apix-desk">
    <div class="ad-brand">
        <img src="<?=$escape($logoUrl)?>" width="118" height="32" alt="APIX">
        <div><strong>Командная экипировка</strong><span>Пошив спортивной формы</span></div>
        <a href="/" target="_blank" rel="noopener">Открыть сайт <span>apixsport.ru</span></a>
    </div>
    <div class="ad-columns">
        <div>
        <?php if ($actions): ?>
            <h3>Быстрые действия</h3>
            <div class="ad-actions">
            <?php foreach ($actions as [$key,$element,$text,$icon]): ?>
                <a href="<?=$url($key,$element)?>"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="<?=$icon?>"/></svg><?=$text?></a>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
            <h3>Памятка редактора</h3>
            <details><summary>Как добавить изделие в каталог?</summary>Выберите «Добавить изделие». Заполните название, символьный код и вид спорта, загрузите фото. В поле «Показывать на страницах» выберите нужные направления. Сохраните и проверьте карточку на сайте.</details>
            <details><summary>Как перенести подраздел?</summary>В «Страницах каталога» откройте нужную страницу. На вкладке «Разделы» выберите основной раздел и сохраните. Адрес и ссылки в меню обновятся. Текст родительской страницы меняется в «Страницах и контактах».</details>
            <details><summary>Где поменять баннер и фотографии?</summary>В «Блоках главной» откройте «Первый экран» для текста и кнопок. Для замены фотографий выберите нужную запись «Коллаж». Проверьте результат на главной.</details>
            <details><summary>Как обновить контакты и карту?</summary>Откройте «Изменить контакты». Телефон и адрес цеха задаются отдельно от реквизитов. Для карты используйте поле «Яндекс Карты».</details>
            <?php if (isset($ids['requests'])): ?>
            <details><summary>Где посмотреть параметры заявки?</summary>Откройте заявку по номеру. В свойствах проверьте телефон, изделие, цвет, игровой номер, тираж и дату. Пустое количество уточните у клиента.</details>
            <?php endif; ?>
        </div>
        <div>
        <?php if (isset($ids['requests'])):
            $today = ConvertTimeStamp(time(),'SHORT');
            $recent = CIBlockElement::GetList(['ID'=>'DESC'],$filter('requests'),false,['nTopCount'=>5],
                ['ID','DATE_CREATE','PROPERTY_SPORT','PROPERTY_QUANTITY']); ?>
            <div class="ad-today"><span>Заявки сегодня</span><strong><?=$count('requests',['>=DATE_CREATE'=>$today])?></strong></div>
            <div class="ad-row"><h3>Последние заявки</h3><a href="<?=$url('requests')?>">Все заявки</a></div>
            <?php $hasRequests=false; while ($row=$recent->Fetch()):
                $hasRequests=true;
                $qty=(int)$row['PROPERTY_QUANTITY_VALUE'];
                $sport=(string)$row['PROPERTY_SPORT_VALUE']; ?>
                <a class="ad-request" href="<?=$url('requests',$row['ID'])?>">
                    <b>№ <?=(int)$row['ID']?></b><span><?=$escape($sport ?: 'Расчёт формы')?><?=$qty?' · '.$qty.' чел.':''?></span>
                    <time><?=$escape($row['DATE_CREATE'])?></time>
                </a>
            <?php endwhile; if (!$hasRequests): ?>
                <p>Заявок пока нет. Здесь появятся последние обращения с сайта.</p>
            <?php endif; ?>
        <?php endif; ?>
            <div class="ad-row"><h3>Содержание сайта</h3><span>Активных</span></div>
            <?php foreach ($sections as $key=>$text): if (!isset($ids[$key])) continue; ?>
                <a class="ad-list" href="<?=$url($key)?>"><?=$text?><b><?=$count($key,['ACTIVE'=>'Y','ACTIVE_DATE'=>'Y'])?></b></a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="ad-footer"><strong>Производство APIX</strong><span><?=$escape($home['PROPERTY_WORK_ADDRESS_VALUE'] ?? '')?></span><span><?=$escape($home['PROPERTY_PUBLIC_PHONE_VALUE'] ?? '')?></span></div>
</div>
