<?php

namespace app\apps\Infrastructure\Database\Models;

use yii\db\ActiveRecord;

class UserRecord extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%users}}';
    }
}
