<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

use yii\web\UploadedFile;

class UpdateMenuElement_PropertyListItemRequest extends UpdateMenuElementRequest
{
    public function __construct(
        public ?UploadedFile $image = null,
    )
    {
    }
}