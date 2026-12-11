<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
<section class="block" id="contact">
<h2>Оденем вашу <em>команду</em></h2>
<div class="contactgrid">
<div>
<h3>Обсудить пошив</h3>
<p><a href="tel:+79373888933">+7 (937) 388-89-33</a></p><a class="ul" href="https://vk.ru/apix21">Написать в VK</a></div>
<form method="post" action="/local/apix/request.php" enctype="multipart/form-data"><?=bitrix_sessid_post()?><label>Имя<input required name="name" autocomplete="given-name"></label><label>Телефон<input required type="tel" name="tel" autocomplete="tel" placeholder="+7 999 000-00-00" pattern="[+0-9 ()\-]{10,18}"></label><label>Вид спорта<select name="sport"><option>Футбол</option><option>Хоккей</option><option>Баскетбол</option><option>Волейбол</option><option>Тренировка</option><option>Мерч</option><option>Киберспорт</option><option>Другое</option></select></label><label>Количество игроков<select name="quantity"><option>10–20</option><option>20–50</option><option>50+</option><option>Другой тираж</option></select></label><label>Комментарий<textarea name="comment" rows="2"></textarea></label><label>Логотип команды<input type="file" name="logo" accept="image/png,image/jpeg,.pdf"></label><label class="agree"><input required type="checkbox" name="consent" value="1"> Согласен на обработку данных заявки</label>
<button class="btn">Отправить заявку</button><output aria-live="polite"><?php
$status=$_SESSION['APIX_REQUEST_STATUS'] ?? '';
unset($_SESSION['APIX_REQUEST_STATUS']);
echo ['ok'=>'Заявка получена.','failed'=>'Не удалось сохранить заявку. Позвоните нам или повторите позже.','invalid'=>'Проверьте контакты и файл логотипа (PNG, JPEG или PDF до 5 МБ).','wait'=>'Повторите отправку через 30 секунд.'][$status] ?? '';
?></output></form></div></section>
