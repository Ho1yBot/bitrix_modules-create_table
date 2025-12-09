<?php
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('DisableEventsCheck', true);
define('BX_BUFFER_USED', true);

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../../..');
chdir($_SERVER['DOCUMENT_ROOT']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';

$found = false;
$res = CModule::GetList();
while ($module = $res->Fetch()) {
    if ($module['ID'] === 'company.customcard') {
        $found = true;
        var_export($module);
        echo PHP_EOL;
    }
}

echo 'found: '.($found ? 'yes' : 'no').PHP_EOL;
