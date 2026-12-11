<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) { exit; }
if (!defined('ERROR_404')) { define('ERROR_404', 'Y'); }
CHTTP::SetStatus('404 Not Found');
$APPLICATION->SetTitle('Страница не найдена');
$APPLICATION->SetPageProperty('title', 'Страница не найдена — APIX');
$APPLICATION->SetPageProperty('robots', 'noindex, follow');
?>
<section class="apix-not-found">
  <strong class="apix-error-code" aria-label="Ошибка 404">404</strong>
  <div><h1>Страница не найдена</h1>
    <p>Посмотрите игровую форму и тренировочную одежду в каталоге APIX.</p>
    <div class="actions"><a class="btn" href="/catalog/">Перейти в каталог</a><a href="/">На главную</a></div>
  </div>
</section>
