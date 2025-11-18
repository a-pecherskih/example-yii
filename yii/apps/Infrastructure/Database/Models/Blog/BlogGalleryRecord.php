<?php

namespace app\apps\Infrastructure\Database\Models\Blog;

class BlogGalleryRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%blog_gallery}}';
    }
}