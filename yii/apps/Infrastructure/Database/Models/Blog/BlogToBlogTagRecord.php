<?php

namespace app\apps\Infrastructure\Database\Models\Blog;

class BlogToBlogTagRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%blog_blog_tag}}';
    }
}