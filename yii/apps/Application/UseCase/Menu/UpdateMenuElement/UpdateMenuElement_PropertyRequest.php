<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

class UpdateMenuElement_PropertyRequest extends UpdateMenuElementRequest
{
    public function __construct(
        public bool  $useAllItems,
        public array $listItemIds,
    )
    {
    }
}