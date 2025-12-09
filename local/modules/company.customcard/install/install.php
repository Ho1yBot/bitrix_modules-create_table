<?php
/**
 * Одноразовый скрипт для ручной установки модуля.
 * Запуск из корня сайта:
 * php -f local/modules/company.customcard/install/install.php
 */

// Переходим в корень сайта (/var/www/www)
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('DisableEventsCheck', true);
define('BX_BUFFER_USED', true);
error_reporting(E_ALL);
ini_set('display_errors', '1');

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../../..');
chdir($_SERVER['DOCUMENT_ROOT']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

global $USER;
if (is_object($USER) && !$USER->IsAuthorized()) {
    // Авторизуемся как админ (обычно ID=1); при другой конфигурации замените ID.
    $USER->Authorize(1);
}

require __DIR__ . '/index.php';

$module = new company_customcard();
$module->DoInstall();

echo "Module company.customcard installed\n";
