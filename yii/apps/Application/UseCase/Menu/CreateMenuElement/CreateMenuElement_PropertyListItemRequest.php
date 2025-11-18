<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

use yii\web\UploadedFile;

class CreateMenuElement_PropertyListItemRequest extends CreateMenuElementRequest
{
    public function __construct(
        public int           $categoryId,
        public int           $propertyId,
        public int           $propertyListItemId,
        public ?UploadedFile $image = null,
    )
    {
    }
}