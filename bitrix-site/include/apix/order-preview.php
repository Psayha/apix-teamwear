<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) exit; ?>
<section class="block" id="contact">
<h2>Узнать цену и срок пошива</h2>
<p>Оставьте телефон. Менеджер уточнит детали и рассчитает заказ.</p>
<div class="contactgrid"><form method="post" action="/local/apix/request.php" enctype="multipart/form-data">
<?=bitrix_sessid_post()?>
<input type="hidden" name="token" value="<?=bin2hex(random_bytes(16))?>">
<?php foreach (['subject','reference','source','page'] as $field): ?>
<input type="hidden" name="<?=$field?>">
<?php endforeach; ?>
<label>Телефон<input required type="tel" name="tel" autocomplete="tel" inputmode="tel" placeholder="+7 (999) 000-00-00" maxlength="25"></label>
<label>Вид спорта<select name="sport"><option value="">Выберите вид спорта</option>
<?php foreach (['Футбол','Хоккей','Баскетбол','Волейбол','Киберспорт','Тренировка','Мерч','Другое'] as $sport): ?><option><?=$sport?></option><?php endforeach; ?>
</select></label>
<details><summary>Добавить детали</summary>
<label>Количество игроков<input type="number" min="1" max="999999" step="1" name="quantity"></label>
<label>К какому дню нужна форма?<input type="date" name="deadline"></label>
<label>Город доставки<input name="city" autocomplete="address-level2" maxlength="120"></label>
<label>Имя<input name="name" autocomplete="given-name" maxlength="120"></label>
<label>Электронная почта<input type="email" name="email" inputmode="email" autocomplete="email" maxlength="180" placeholder="name@company.ru"></label>
<label>Комментарий<textarea name="comment" rows="2" maxlength="3000"></textarea></label>
<label>Логотип команды (PNG, JPEG или PDF до 5 МБ)<input type="file" name="logo" accept="image/png,image/jpeg,application/pdf"></label>
</details>
<input type="hidden" name="consent_rev" value="2026-12-12">
<label class="agree"><input required type="checkbox" name="consent" value="1"><span>Даю <a href="/consent/" target="_blank" rel="noopener">согласие на обработку персональных данных</a></span></label>
<a class="policy-link" href="/privacy/" target="_blank" rel="noopener">Политика обработки данных</a>
<button type="submit" class="btn">Запросить расчёт</button><output aria-live="polite"></output>
</form></div></section>
