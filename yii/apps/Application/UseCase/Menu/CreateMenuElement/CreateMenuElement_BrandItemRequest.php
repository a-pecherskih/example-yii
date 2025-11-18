<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

class CreateMenuElement_BrandItemRequest extends CreateMenuElementRequest
{
    public function __construct(
        public int $categoryId,
        public int $brandItemId,
    )
    {
    }
}