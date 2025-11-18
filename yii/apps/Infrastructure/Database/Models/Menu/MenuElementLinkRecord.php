<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

/**
 * @property int $id
 * @property int $menu_element_id
 * @property string $url
 * @property string $name
 */
class MenuElementLinkRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_elements_link}}';
    }
}