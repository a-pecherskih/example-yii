<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

class UpdateMenuElement_LinkRequest extends UpdateMenuElementRequest
{
    public function __construct(
        public string $name,
        public string $link,
    )
    {
    }
}