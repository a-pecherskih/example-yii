<?php

namespace app\apps\Infrastructure\Database\Models\Blog;

class BlogLikeRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%blog_likes}}';
    }
}