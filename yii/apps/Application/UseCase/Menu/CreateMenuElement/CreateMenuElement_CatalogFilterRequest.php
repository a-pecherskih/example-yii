<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

use yii\web\UploadedFile;

class CreateMenuElement_CatalogFilterRequest extends CreateMenuElementRequest
{
    public function __construct(
        public ?string $name,
        public int    $filterId,
        public ?UploadedFile $image = null,
    )
    {
    }
}