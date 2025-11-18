<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

class CreateMenuElement_PropertyRequest extends CreateMenuElementRequest
{
    public function __construct(
        public int   $categoryId,
        public int   $propertyId,
        public bool  $useAllItems,
        public array $listItemIds,
    )
    {
    }
}