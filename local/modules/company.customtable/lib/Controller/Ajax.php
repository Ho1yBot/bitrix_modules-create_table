<?php
namespace Company\CustomTable\Controller;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Loader;
use Bitrix\Main\Type\DateTime;
use Company\CustomTable\MyTable;

class Ajax extends Controller
{
    public function configureActions()
    {
        return [
            'logClick' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
                    new ActionFilter\Csrf(), 
                ],
            ],
        ];
    }

    public function logClickAction(string $context = null)
    {
        if (!Loader::includeModule('company.customtable')) {
            $this->addError(new \Bitrix\Main\Error('Module not loaded'));
            return null;
        }

        global $USER;
        $userId = is_object($USER) && $USER->isAuthorized() ? (int)$USER->getId() : null;

        try {
            $result = MyTable::add([
                'USER_ID'    => $userId,
                'CLICKED_AT' => new DateTime(),
                'CONTEXT'    => $context,
            ]);
        } catch (\Throwable $e) {
            $this->addError(new \Bitrix\Main\Error('DB error: '.$e->getMessage()));
            return null;
        }

        if (!$result->isSuccess()) {
            foreach ($result->getErrorMessages() as $message) {
                $this->addError(new \Bitrix\Main\Error($message));
            }
            return null;
        }

        return [
            'status' => 'ok',
            'id'     => $result->getId(),
            'user'   => $userId,
            'context'=> $context,
        ];
    }
}
