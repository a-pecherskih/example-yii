<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

use yii\web\UploadedFile;

class UpdateMenuElement_CatalogFilterRequest extends UpdateMenuElementRequest
{
    public function __construct(
        public ?string       $menuName,
        public int           $filterId,
        public ?UploadedFile $image = null,
    )
    {
    }

}