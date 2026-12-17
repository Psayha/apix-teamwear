<?php
if (PHP_SAPI!=='cli') exit(1);
define('B_PROLOG_INCLUDED', true);
require __DIR__.'/../bitrix-site/local/apix/seo-text.php';
function htmlspecialcharsbx($text) { return htmlspecialchars($text, ENT_QUOTES); }
function apixEditArea(...$args) {}
$APPLICATION = new class { function GetShowIncludeAreas() { return false; } };
ob_start();
apixSeoText(['ID'=>1,'SEO_HEADING'=>'Скрыт','SEO_TEXT'=>'   '], 'pages');
if (ob_get_clean()!=='') throw new RuntimeException('Empty section rendered');
ob_start();
apixSeoText(['ID'=>2,'SEO_HEADING'=>'Крой & размер','SEO_TEXT'=>"Ткань\r\nШов\r\n\r\n<script>"], 'pages');
$html = ob_get_clean();
if (substr_count($html,'<p>')!==2 || !str_contains($html,'Крой &amp; размер') ||
    !str_contains($html,'<br') || !str_contains($html,'&lt;script&gt;')) throw new RuntimeException('Invalid markup');
echo "SEO block OK\n";
