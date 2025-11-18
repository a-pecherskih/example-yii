<?php

namespace app\apps\Infrastructure\Database\Models\Blog;

class BlogToBlogCategoryRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%blog_blog_category}}';
    }
}