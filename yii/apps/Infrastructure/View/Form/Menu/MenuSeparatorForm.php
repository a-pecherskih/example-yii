<?php

namespace app\apps\Infrastructure\View\Form\Menu;

use yii\base\Model;

class MenuSeparatorForm extends Model
{
    public $emtpy;

    /**
     * @param array $config
     */
    public function __construct($config = [])
    {
        parent::__construct($config);
    }

    public function rules(): array
    {
        return [
            [['emtpy'], 'safe'],
        ];
    }
}