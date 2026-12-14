<?php
if (PHP_SAPI!=='cli') exit(1);
define('B_PROLOG_INCLUDED',true);
require __DIR__.'/../bitrix-site/local/apix/product-fields.php';

function checkProduct($actual,$expected): void {
    if ($actual!==$expected) throw new RuntimeException(var_export([$actual,$expected],true));
}

$pages=[10=>['label'=>'Мерч'],20=>['label'=>'Толстовки'],30=>['label'=>'Худи']];
checkProduct(apixProductParent(['PAGES'=>['20'],'V2_PRIMARY_PAGE'=>'10'],$pages),20);
checkProduct(apixProductParent(['PAGES'=>['20','30'],'V2_PRIMARY_PAGE'=>'30'],$pages),30);
checkProduct(apixProductParent(['PAGES'=>['40','20'],'V2_PRIMARY_PAGE'=>'40'],$pages),20);
checkProduct(apixProductParent(['PAGES'=>['40']],$pages),0);
checkProduct(apixProductParent(['V2_PRIMARY_PAGE'=>10],$pages),0);
checkProduct(apixProductTitle(['NAME'=>'Свитер'],[]),'Свитер на заказ');
checkProduct(apixProductTitle(['NAME'=>'Футболка на заказ'],['ELEMENT_PAGE_TITLE'=>'  ']),'Футболка на заказ');
checkProduct(apixProductTitle(['NAME'=>'Форма'],['ELEMENT_PAGE_TITLE'=>'Для либеро']),'Для либеро');
$model=['NAME'=>'Форма','V2_PRODUCT_H1'=>'Волейбольная форма для игроков и либеро'];
checkProduct(apixProductTitle($model,['ELEMENT_PAGE_TITLE'=>'Для либеро']),'Для либеро');
checkProduct(apixProductTitle($model,['ELEMENT_PAGE_TITLE'=>'  ']),$model['V2_PRODUCT_H1']);
checkProduct(apixProductTitle($model,[]),$model['V2_PRODUCT_H1']);

function htmlspecialcharsbx($text) { return htmlspecialchars($text,ENT_QUOTES); }
function apixEditArea(...$args) {}
function collectionMedia(...$args) {}
function collectionCTA(...$args) {}
function collectionEstimate(...$args) {return false;}
function apixGuideLinks() {return ['/sizes/'=>'Как снять мерки'];}

function productHtml($title,$fields,$parentWarning=false) {
    $kind='product';
    $slug='basket';
    $cta=$related='';
    $entry=$fields+['ID'=>1,'NAME'=>'Форма','SPORT'=>['Баскетбол'],'V2_ANSWER'=>'Майка и шорты','V2_REORDER'=>'','DETAIL_TEXT'=>''];
    $cases=1;
    $work=null;
    ob_start();
    require __DIR__.'/../bitrix-site/local/apix/collection-detail.php';
    return ob_get_clean();
}

$html=productHtml('Майка и шорты на заказ',['V2_FIT'=>'Крой & посадка']);
checkProduct(str_contains($html,'<h1>Майка и шорты <em>на заказ</em></h1>'),true);
checkProduct(str_contains($html,'Крой &amp; посадка'),true);
checkProduct(str_contains($html,'href="/sizes/">Как снять мерки'),true);
checkProduct(str_contains($html,'role="status"'),false);
$html=productHtml('Для <либеро>',['V2_FIT'=>'  '],true);
checkProduct(str_contains($html,'<h1>Для &lt;либеро&gt;</h1>'),true);
checkProduct(str_contains($html,'id="product-specs"'),false);
checkProduct(str_contains($html,'role="status"'),true);
echo "Product parent, title, editor warning and details passed\n";
