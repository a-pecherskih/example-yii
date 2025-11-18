<?php

namespace app\apps\Infrastructure\Database\Models\Blog;

class BlogCategoryRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%blog_categories}}';
    }

    public function getBlogCount()
    {
        return $this->hasMany(BlogToBlogCategoryRecord::class, ['category_id' => 'id'])->count();
    }
}