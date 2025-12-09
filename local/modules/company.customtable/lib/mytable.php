<?php
namespace Company\CustomTable;

use Bitrix\Main;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

/**
 * ORM-таблица для логов кликов по панели профиля.
 */
class MyTable extends Main\Entity\DataManager
{
    public static function getTableName()
    {
        return 'b_company_custom_data';
    }

    public static function getMap()
    {
        return [
            new Main\Entity\IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            new Main\Entity\IntegerField('USER_ID', [
                'required' => false,
            ]),
            new Main\Entity\DatetimeField('CLICKED_AT', [
                'required' => true,
            ]),
            new Main\Entity\StringField('CONTEXT', [
                'required' => false,
                'validation' => function () {
                    return [
                        new Main\Entity\Validator\Length(null, 255),
                    ];
                },
            ]),
        ];
    }
}
