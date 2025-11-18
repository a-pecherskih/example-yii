<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

class CreateMenuElement_GroupRequest extends CreateMenuElementRequest
{
    public function __construct(
        public string $name,
    )
    {
    }
}