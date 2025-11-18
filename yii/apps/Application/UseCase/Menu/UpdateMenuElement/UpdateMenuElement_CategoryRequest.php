<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

class UpdateMenuElement_CategoryRequest extends UpdateMenuElementRequest
{
    public function __construct(
        public ?string $allName,
        public ?string $allLink,
    )
    {
    }
}