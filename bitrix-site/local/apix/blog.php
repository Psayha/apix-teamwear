<?php
use Bitrix\Main\Config\Option;
use Bitrix\Main\Page\Asset;
use Bitrix\Iblock\InheritedProperty\ElementValues;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit;
require_once __DIR__.'/faq.php';
require_once __DIR__.'/home-thumbs.php';
$blogId=(int)Option::get('main','apix_blog_id');
$staticId=(int)Option::get('main','apix_static_id');
$path=(string)parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$landing=apixStatic('blog');
if (!$blogId || !$landing || !preg_match('~^/blog/(?:(?:index\.php)|([a-z0-9-]+)/?)?$~D',$path,$matches)) {
    require __DIR__.'/not-found.php';
    return;
}

$slug=$matches[1] ?? '';
$post=null;
if ($slug !== '') {
    $post=CIBlockElement::GetList([],[
        'IBLOCK_ID'=>$blogId,'=CODE'=>$slug,'ACTIVE'=>'Y','ACTIVE_DATE'=>'Y','CHECK_PERMISSIONS'=>'Y'
    ],false,false,[
        'ID','IBLOCK_ID','NAME','CODE','PREVIEW_TEXT','PREVIEW_PICTURE',
        'DETAIL_PICTURE','DETAIL_TEXT','DETAIL_TEXT_TYPE','PROPERTY_TOPIC','PROPERTY_POST_AUTHOR',
        'PROPERTY_POST_ROLE','PROPERTY_POST_PUBLISHED','PROPERTY_POST_UPDATED'
    ])->Fetch();
    if (!$post) {
        require __DIR__.'/not-found.php';
        return;
    }
}
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH.'/blog.css');
$block=$post?$blogId:$staticId;
$id=(int)($post['ID'] ?? $landing['ID']);
$seo=(new ElementValues($block,$id))->getValues();
$title=($seo['ELEMENT_PAGE_TITLE'] ?? '') ?: ($post['NAME'] ?? $landing['NAME']);
$lead=trim(strip_tags((string)($post ? $post['PREVIEW_TEXT'] : $landing['TEXT'])));
$description=($seo['ELEMENT_META_DESCRIPTION'] ?? '') ?: ($lead ?: $title.' — APIX');
$canonical='/blog/'.($post?$slug.'/':'');
$origin='https://apixsport.ru';
if (!$post) $description = ($landing['SEO_DESCRIPTION'] ?? '') ?: $description;
$APPLICATION->SetTitle($title);
$APPLICATION->SetPageProperty('title',(!$post ? ($landing['V2_HEADLINE'] ?? '') : '') ?: ($seo['ELEMENT_META_TITLE'] ?? '') ?: $title.' — APIX');
$APPLICATION->SetPageProperty('description',$description);
$APPLICATION->AddHeadString('<link rel="canonical" href="'.$origin.$canonical.'">',true);
$crumbs=['/'=>'Главная','/blog/'=>$landing['NAME'],$canonical=>$title];
$trail=[];
foreach ($crumbs as $url=>$name) {
    $trail[]=['@type'=>'ListItem','position'=>count($trail)+1,'name'=>$name,'item'=>$origin.$url];
}
$schema=static function (array $data) use ($APPLICATION) {
    $APPLICATION->AddHeadString('<script type="application/ld+json">'.json_encode(
        ['@context'=>'https://schema.org']+$data,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES
    ).'</script>',true);
};
$schema(['@type'=>'BreadcrumbList','itemListElement'=>$trail]);
if ($post) {
    $photo=(int)(($post['DETAIL_PICTURE'] ?? 0) ?: ($post['PREVIEW_PICTURE'] ?? 0));
    $src=$photo ? CFile::GetPath($photo) : '';
    $byline=trim((string)($post['PROPERTY_POST_AUTHOR_VALUE'] ?? ''));
    $role=trim((string)($post['PROPERTY_POST_ROLE_VALUE'] ?? ''));
    $metadata=[];
    if ($byline!=='') {
        $metadata['author']=['@type'=>'Person','name'=>$byline];
        if ($role!=='') $metadata['author']['jobTitle']=$role;
    }
    $dates=[];
    foreach (['datePublished'=>'POST_PUBLISHED','dateModified'=>'POST_UPDATED'] as $key=>$field) {
        $value=trim((string)($post['PROPERTY_'.$field.'_VALUE'] ?? ''));
        if (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/D',$value)) continue;
        $date=DateTimeImmutable::createFromFormat('!d.m.Y',$value);
        if (!$date || $date->format('d.m.Y')!==$value || $date>new DateTimeImmutable('today')) continue;
        $iso=$date->format('Y-m-d');
        if ($key==='dateModified' && $iso<=($metadata['datePublished'] ?? '')) continue;
        $metadata[$key]=$iso;
        $dates[$key]=$value;
    }
    $schema(['@type'=>'BlogPosting','headline'=>$title,'description'=>$description,
        'mainEntityOfPage'=>$origin.$canonical,'publisher'=>['@type'=>'Organization','name'=>'APIX','url'=>$origin.'/']]
        + $metadata + ($src?['image'=>$origin.$src]:[]));
    apixEditArea('apix_blog_article','blog',$id,'Изменить статью');
} else {
    $schema(['@type'=>'Blog','name'=>$title,'description'=>$description,'url'=>$origin.$canonical]);
    apixEditStatic('blog','Изменить страницу блога');
    apixEditArea('apix_blog_intro','static',$id,'Изменить вступление');
    apixEditArea('apix_blog_list','blog',0,'Добавить статью',true);
}
apixEditArea('faq',$post?'blog':'static',$id,'Изменить вопросы и ответы');
?>
<div class="apix-page">
    <div role="navigation" class="crumb" aria-label="Хлебные крошки">
    <?php foreach ($crumbs as $url=>$name): ?>
        <?php if ($url!=='/') echo ' / '; ?>
        <?php if ($url===$canonical): ?><span aria-current="page"><?=htmlspecialcharsbx($name)?></span>
        <?php else: ?><a href="<?=htmlspecialcharsbx($url)?>"><?=htmlspecialcharsbx($name)?></a><?php endif; ?>
    <?php endforeach; ?>
    </div>
    <div class="collection apix-blog">
    <?php if ($post): ?>
        <article id="apix_blog_article">
            <div class="blog-head<?= $src?' has-photo':'' ?>">
                <div>
                    <?php if (!empty($post['PROPERTY_TOPIC_VALUE'])): ?><div class="eyebrow"><?=htmlspecialcharsbx($post['PROPERTY_TOPIC_VALUE'])?></div><?php endif; ?>
                    <h1><?=htmlspecialcharsbx($title)?></h1>
                    <?php if ($lead): ?><p class="collection-intro"><?=htmlspecialcharsbx($lead)?></p><?php endif; ?>
                    <?php if ($byline!=='' || $dates): ?>
                        <p class="model-note">
                            <?php if ($byline!==''): ?>Автор — <?=htmlspecialcharsbx($byline.($role!==''?', '.$role:''))?><?php endif; ?>
                            <?php foreach ($dates as $key=>$value): ?>
                                <?= $byline!=='' || $key!==array_key_first($dates)?' · ':'' ?>
                                <?=$key==='datePublished'?'Опубликовано':'Обновлено'?> <time datetime="<?=$metadata[$key]?>"><?=$value?></time>
                            <?php endforeach; ?>
                        </p>
                    <?php endif; ?>
                </div>
                <?php if ($src): ?><img <?=apixThumb($photo,'(max-width:760px) 94vw, min(43vw, 634px)','',[400,640,880])?> alt="" width="780" height="520" fetchpriority="high"><?php endif; ?>
            </div>
            <div class="blog-text">
                <?php
                $body=(string)$post['DETAIL_TEXT'];
                if ($post['DETAIL_TEXT_TYPE']==='html') {
                    $cleaner=new CBXSanitizer;
                    $cleaner->SetLevel(CBXSanitizer::SECURE_LEVEL_HIGH);
                    $cleaner->AddTags(['h2'=>[],'h3'=>[],'a'=>['href'],'p'=>[],'ul'=>[],'ol'=>[],'li'=>[]]);
                    echo $cleaner->SanitizeHtml($body);
                } else {
                    foreach (preg_split('/\R\s*\R/u',trim($body),-1,PREG_SPLIT_NO_EMPTY) as $text) {
                        echo '<p>'.nl2br(htmlspecialcharsbx($text)).'</p>';
                    }
                }
                ?>
                <div class="model-actions">
                    <a class="btn" href="/#contact" data-origin="Блог" data-request="<?=htmlspecialcharsbx($title)?>">Обсудить пошив</a>
                    <a class="text-action" href="/blog/">Все статьи</a>
                </div>
            </div>
        </article>
    <?php else: ?>
        <div id="apix_blog_intro">
            <h1><?=htmlspecialcharsbx($title)?></h1>
            <?php if ($lead): ?><p class="collection-intro"><?=nl2br(htmlspecialcharsbx($lead))?></p><?php endif; ?>
        </div>
        <div id="apix_blog_list">
            <?php $APPLICATION->IncludeComponent('bitrix:news.list','apix-blog',[
                'IBLOCK_TYPE'=>'apix','IBLOCK_ID'=>$blogId,'NEWS_COUNT'=>12,
                'SORT_BY1'=>'SORT','SORT_ORDER1'=>'ASC','SORT_BY2'=>'ID','SORT_ORDER2'=>'DESC',
                'FIELD_CODE'=>['CODE','PREVIEW_TEXT','PREVIEW_PICTURE','DETAIL_PICTURE'],'PROPERTY_CODE'=>['TOPIC'],
                'CHECK_DATES'=>'Y','SET_TITLE'=>'N','INCLUDE_IBLOCK_INTO_CHAIN'=>'N','SET_META_DESCRIPTION'=>'N',
                'SET_META_KEYWORDS'=>'N','SET_BROWSER_TITLE'=>'N','SET_LAST_MODIFIED'=>'N',
                'CACHE_GROUPS'=>'Y','CACHE_TYPE'=>'A','CACHE_TIME'=>3600,
                'DISPLAY_TOP_PAGER'=>'N','DISPLAY_BOTTOM_PAGER'=>'Y','PAGER_TITLE'=>'Статьи','PAGER_SHOW_ALWAYS'=>'N'
            ]); ?>
        </div>
    <?php endif; ?>
    <?php apixFaq($block,$id,'blog'); ?>
    </div>
</div>
