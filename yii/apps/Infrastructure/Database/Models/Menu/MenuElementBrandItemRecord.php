<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

/**
 * @property int $id
 * @property int $menu_element_id
 * @property int $category_id
 * @property int $brand_id
 */
class MenuElementBrandItemRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_elements_brand_items}}';
    }
}