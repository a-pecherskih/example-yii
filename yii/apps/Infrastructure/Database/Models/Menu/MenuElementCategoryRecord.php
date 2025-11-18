<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

/**
 * @property int $id
 * @property int $menu_element_id
 * @property int $category_id
 * @property string $all_name
 * @property string $all_link
 */
class MenuElementCategoryRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_elements_category}}';
    }
}