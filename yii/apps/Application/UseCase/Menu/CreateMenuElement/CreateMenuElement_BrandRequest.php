<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

class CreateMenuElement_BrandRequest extends CreateMenuElementRequest
{
    public function __construct(
        public int   $categoryId,
        public bool  $useAllItems,
        public array $brandItemIds,
    )
    {
    }
}