<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

use app\apps\Domain\ValueObject\MenuType;
use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property string $type
 * @property int $sort
 * @property int $active
 * @property ?int $parent_menu_element_id
 * @property ?int $icon
 * @property string $created_at
 * @property string $updated_at
 */
class MenuElementRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_elements}}';
    }

    public function getType()
    {
        return MenuType::{$this->type};
    }

    public function getChildren(): ActiveQuery
    {
        return $this->hasMany(MenuElementRecord::class, ['parent_menu_element_id' => 'id']);
    }
}