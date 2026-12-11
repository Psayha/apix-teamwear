<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) { die(); } ?>
</main>
<dialog id="order-modal" aria-label="Рассчитать заказ"><button type="button" class="order-close" aria-label="Закрыть">Закрыть</button>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW"=>"file","PATH"=>"/include/apix/contact.php"],false); ?></dialog>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", [
    "AREA_FILE_SHOW" => "file",
    "PATH" => "/include/apix/footer.php",
], false); ?>
</body>
</html>
