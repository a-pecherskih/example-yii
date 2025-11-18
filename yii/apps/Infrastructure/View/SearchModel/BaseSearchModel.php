<?php

namespace app\apps\Infrastructure\View\SearchModel;

use yii\base\Model;
use yii\helpers\Html;

abstract class BaseSearchModel extends Model
{
    public function getBooleanText(int $value, string $activeText = 'Да', string $inanactiveText = 'Нет'): string
    {
        return match ($value) {
            1 => Html::tag('span', $activeText, ['class' => 'label label-success', 'title' => $activeText]),
            0 => Html::tag('span', $inanactiveText, ['class' => 'label label-default', 'title' => $inanactiveText]),
        };
    }
}