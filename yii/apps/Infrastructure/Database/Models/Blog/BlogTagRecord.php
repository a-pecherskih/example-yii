<?php

namespace app\apps\Infrastructure\Database\Models\Blog;

use app\apps\Infrastructure\Database\Models\BlogRecord;

class BlogTagRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%blog_tags}}';
    }

    public function getBlogCount()
    {
        return $this->hasMany(BlogToBlogTagRecord::class, ['tag_id' => 'id'])->count();
    }
}