<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Application;
use Bitrix\Main\Loader;

Loc::loadMessages(__FILE__);

if (file_exists(__DIR__ . '/../.description.php'))
{
    include __DIR__ . '/../.description.php';
}

class company_customtable extends CModule
{
    public $MODULE_ID = "company.customtable";
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        global $arModuleVersion;

        $this->MODULE_ID = "company.customtable";
        $this->MODULE_VERSION = $arModuleVersion["VERSION"] ?? "0.0.1";
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"] ?? "2025-12-08";

        $this->MODULE_NAME = Loc::getMessage("COMPANY_CUSTOMTABLE_MODULE_NAME");
        $this->MODULE_DESCRIPTION = Loc::getMessage("COMPANY_CUSTOMTABLE_MODULE_DESC");

        $this->PARTNER_NAME = "Company";
        $this->PARTNER_URI = "https://example.com";
    }

    public function DoInstall()
    {
        RegisterModule($this->MODULE_ID);
        RegisterModuleDependences(
            'main',
            'OnEpilog',
            $this->MODULE_ID,
            \Company\CustomTable\ProfilePanel::class,
            'onEpilog'
        );

        Loader::includeModule($this->MODULE_ID);
        $connection = Application::getConnection();
        $tableName = \Company\CustomTable\MyTable::getTableName();
        if (!$connection->isTableExists($tableName)) {
            $connection->queryExecute("
                CREATE TABLE IF NOT EXISTS {$tableName} (
                    ID int(11) NOT NULL AUTO_INCREMENT,
                    USER_ID int(11) NULL,
                    CLICKED_AT datetime NOT NULL,
                    CONTEXT varchar(255) NULL,
                    PRIMARY KEY (ID)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8
            ");
        }
    }

    public function DoUninstall()
    {
        UnRegisterModuleDependences(
            'main',
            'OnEpilog',
            $this->MODULE_ID,
            \Company\CustomTable\ProfilePanel::class,
            'onEpilog'
        );
        UnRegisterModule($this->MODULE_ID);
    }
}
