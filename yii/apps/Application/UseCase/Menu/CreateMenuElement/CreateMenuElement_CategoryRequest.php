<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

class CreateMenuElement_CategoryRequest extends CreateMenuElementRequest
{
    public function __construct(
        public int     $categoryId,
        public ?string $allName,
        public ?string $link,
    )
    {
    }
}