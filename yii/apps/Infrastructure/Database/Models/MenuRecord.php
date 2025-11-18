<?php

namespace app\apps\Infrastructure\Database\Models;

class MenuRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%menu}}';
    }
}