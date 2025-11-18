<?php

namespace app\apps\Infrastructure\Database\Models\Blog;

class BlogVisitorRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%blog_visitors}}';
    }
}