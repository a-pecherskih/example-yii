<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

/**
 * @property int $id
 * @property int $menu_element_id
 * @property int $category_id
 * @property bool $use_all_brands
 */
class MenuElementBrandRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_elements_brand}}';
    }
}