<?php
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_STATISTIC', true);
define('NOT_CHECK_PERMISSIONS', true);
define('DisableEventsCheck', true);
define('BX_BUFFER_USED', true);

$_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../../../..');
chdir($_SERVER['DOCUMENT_ROOT']);
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';

$id = 'company.customcard';
$installed = \Bitrix\Main\ModuleManager::isModuleInstalled($id) ? 'yes' : 'no';
$list = \Bitrix\Main\ModuleManager::getInstalledModules();

echo "installed: {$installed}\n";
echo "in list: ".(array_key_exists($id, $list) ? 'yes' : 'no')."\n";
echo "all modules:\n";
foreach ($list as $moduleId => $moduleDesc) {
    echo "- {$moduleId}\n";
}
