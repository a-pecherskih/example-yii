<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

class UpdateMenuElement_BrandItemRequest extends UpdateMenuElementRequest
{
    public function __construct(
        public int $brandId
    )
    {
    }
}