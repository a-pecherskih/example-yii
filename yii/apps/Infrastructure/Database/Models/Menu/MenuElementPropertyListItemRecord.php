<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

/**
 * @property int $id
 * @property int $menu_element_id
 * @property int $category_id
 * @property int $property_list_id
 * @property int $property_list_item_id
 * @property int $image
 * @property int $sort
 */
class MenuElementPropertyListItemRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_elements_property_list_items}}';
    }
}