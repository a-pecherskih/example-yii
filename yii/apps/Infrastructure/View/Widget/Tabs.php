<?php

namespace app\apps\Infrastructure\View\Widget;

use yii\bootstrap\Html;

class Tabs extends \yii\bootstrap\Tabs
{
    protected function renderItems()
    {
        return Html::tag('div', parent::renderItems(), ['class' => 'nav-tabs-custom']);
    }
}