<?php
use Bitrix\Main\Application;
use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

Loc::loadMessages(__FILE__);

class company_customcard extends CModule
{
    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__.'/version.php';

        $this->MODULE_ID = 'company.customcard';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'] ?? '1.0.0';
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'] ?? '2025-12-05 11:00:00';
        $this->MODULE_NAME = Loc::getMessage('COMPANY_CUSTOMCARD_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('COMPANY_CUSTOMCARD_MODULE_DESC');
        $this->PARTNER_NAME = 'Company';
        $this->PARTNER_URI = 'https://example.com';
    }

    public function DoInstall()
    {
        UnRegisterModuleDependences(
            'main',
            'OnEpilog',
            $this->MODULE_ID,
            \Company\CustomCard\EventHandler::class,
            'onEpilog'
        );

        RegisterModule($this->MODULE_ID);

        RegisterModuleDependences(
            'main',
            'OnEpilog',
            $this->MODULE_ID,
            \Company\CustomCard\EventHandler::class,
            'onEpilog'
        );
    }

    public function DoUninstall()
    {
        UnRegisterModuleDependences(
            'main',
            'OnEpilog',
            $this->MODULE_ID,
            \Company\CustomCard\EventHandler::class,
            'onEpilog'
        );

        UnRegisterModule($this->MODULE_ID);
    }
}
