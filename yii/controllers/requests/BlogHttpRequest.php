<?php

namespace app\controllers\requests;

use yii\base\Model;

class BlogHttpRequest extends Model
{
    public $page;
    public $perPage;
    public $sort;

    public function rules()
    {
        return [
            [['page', 'perPage', 'sort'], 'required'],
            [['page', 'perPage', 'sort'], 'numeric'],
        ];
    }
}