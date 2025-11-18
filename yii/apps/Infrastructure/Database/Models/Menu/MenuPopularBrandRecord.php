<?php

namespace app\apps\Infrastructure\Database\Models\Menu;

use app\apps\Infrastructure\Database\Models\BrandRecord;
use app\apps\Infrastructure\Database\Models\CategoryRecord;
use app\apps\Infrastructure\Database\Models\FileRecord;
use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property int $category_id
 * @property int $brand_id
 * @property int $image_id
 * @property bool $active
 * @property int $sort
 * @property ?string $name
 * @property string $created_at
 * @property string $updated_at
 */
class MenuPopularBrandRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu_popular_brands}}';
    }

    public function getCategory(): ActiveQuery
    {
        return $this->hasOne(CategoryRecord::class, ['id' => 'category_id']);
    }

    public function getBrand(): ActiveQuery
    {
        return $this->hasOne(BrandRecord::class, ['id' => 'brand_id']);
    }

    public function getImageFile()
    {
        return $this->hasOne(FileRecord::class, ['id' => 'image_id']);
    }
}