<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

/**
 * @property int $id
 * @property int $catalog_filter_id
 * @property int $menu_element_id
 * @property string $name
 * @property ?int $image
 */
class MenuElementCatalogFilterRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_elements_catalog_filter}}';
    }
}