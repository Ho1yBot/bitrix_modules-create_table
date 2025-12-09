<?php
use Bitrix\Main\Loader;

// Регистрируем автозагрузку классов модуля:
// - MyTable: пример ORM-таблицы (можете расширить под свои данные)
// - ProfilePanel: логика вставки панели в профиль пользователя.
// - Controller\Ajax: ajax-контроллер для логирования кликов.
Loader::registerAutoLoadClasses('company.customtable', [
    'Company\\CustomTable\\MyTable'        => 'lib/mytable.php',
    'Company\\CustomTable\\ProfilePanel'   => 'lib/profilepanel.php',
    'Company\\CustomTable\\Controller\\Ajax' => 'lib/Controller/Ajax.php',
]);
