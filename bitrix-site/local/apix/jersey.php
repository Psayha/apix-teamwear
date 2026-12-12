<?php if (!defined('APIX_COLLECTION_PREVIEW')) exit; ?>
<section class="jersey" id="try" data-stage="preview">
    <div class="jersey-art">
        <svg viewBox="0 0 520 420" role="img" aria-label="Спинка хоккейного свитера">
          <defs>
            <path id="silhouette" d="M206 34Q260 52 314 34L395 64Q416 70 427 99L504 293 432 326 377 211 385 396Q260 416 135 396L144 211 88 326 16 293 93 98Q104 72 125 64Z"/>
            <clipPath id="jersey-cut"><use href="#silhouette"/></clipPath>
            <linearGradient id="folds">
              <stop stop-opacity=".2"/><stop offset=".18" stop-color="white" stop-opacity=".09"/>
              <stop offset=".28" stop-opacity=".24"/><stop offset=".38" stop-color="white" stop-opacity=".04"/>
              <stop offset=".66" stop-opacity=".06"/><stop offset=".72" stop-opacity=".24"/>
              <stop offset=".83" stop-color="white" stop-opacity=".06"/><stop offset="1" stop-opacity=".2"/>
            </linearGradient>
            <pattern id="weave" width="4" height="4" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r=".8" opacity=".17"/></pattern>
          </defs>
          <g clip-path="url(#jersey-cut)">
            <use href="#silhouette" fill="#115644" id="shirt-color"/>
            <path d="M40 118L168 60Q260 103 352 60L480 118V12H40Z" fill="#fff" opacity=".14"/>
            <path d="M189 30Q260 99 331 30" stroke="#f7faf6" stroke-width="13" fill="none"/>
            <path d="M125 64Q179 118 144 211M395 64Q340 118 377 211" stroke="#152821" stroke-width="2" opacity=".4" fill="none"/>
            <g fill="none" stroke="#faf9ed"><path d="M122 354Q260 372 398 354M42 204L126 245M478 204L394 245" stroke-width="21"/>
              <path d="M122 333Q260 350 398 333M52 186L132 225M468 186L388 225" stroke-width="5"/></g>
            <text x="260" y="130" text-anchor="middle" fill="white" letter-spacing="3" font-weight="700" font-size="22">КОМАНДА</text>
            <text x="260" y="298" text-anchor="middle" fill="white" font-size="178" font-family="Exo 2, sans-serif" font-weight="900" id="shirt-number">17</text>
            <use href="#silhouette" fill="url(#weave)"/><use href="#silhouette" fill="url(#folds)"/>
          </g>
        </svg>
        <span>Эскиз для обсуждения · Вид со спины</span>
    </div>
    <div class="jersey-controls">
        <div class="eyebrow">Примерка</div>
        <h2>Цвет и номер</h2>
        <p>Выберите клубный цвет. Точный оттенок и расположение номера согласуем на макете.</p>
        <div class="jersey-colors" role="group" aria-label="Цвет свитера">
        <?php foreach (['Зелёный'=>'#115644','Синий'=>'#214fa4','Красный'=>'#ac2438','Чёрный'=>'#242629'] as $color=>$hex): ?>
            <button type="button" aria-label="<?=$color?>" aria-pressed="false" style="--swatch:<?=$hex?>" data-color="<?=$color?>"></button>
        <?php endforeach; ?>
        <span data-color-label>Цвет не выбран</span></div>
        <div class="jersey-fields">
            <label>Игровой номер<input id="sample-number" inputmode="numeric" placeholder="Например, 09" autocomplete="off"></label>
            <label>Игроков<input type="text" inputmode="numeric" id="team-size" placeholder="Количество" autocomplete="off"></label>
        </div>
        <p role="alert" class="jersey-error"></p>
        <p class="model-note" data-example>Зелёный цвет и № 17 показаны для примера.</p>
        <div class="model-actions"><?php collectionCTA('Запросить расчёт','Примерка',$entry); ?><button type="button" class="text-action" data-clear>Сбросить</button></div>
    </div>
</section>
