<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

class CreateMenuElement_LinkRequest extends CreateMenuElementRequest
{
    public function __construct(
        public string $name,
        public string $link,
    )
    {
    }
}