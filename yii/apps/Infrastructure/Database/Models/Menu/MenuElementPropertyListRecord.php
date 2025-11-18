<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property int $menu_element_id
 * @property int $category_id
 * @property int $property_list_id
 * @property bool $use_all_items
 */
class MenuElementPropertyListRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_elements_property_list}}';
    }
}