<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

class UpdateMenuElement_BrandRequest extends UpdateMenuElementRequest
{
    public function __construct(
        public bool  $useAllItems,
        public array $brandItemIds,
    )
    {
    }
}