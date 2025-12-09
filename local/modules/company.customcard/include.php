<?php
use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses('company.customcard', [
    'Company\\CustomCard\\EventHandler' => 'lib/eventhandler.php',
]);
