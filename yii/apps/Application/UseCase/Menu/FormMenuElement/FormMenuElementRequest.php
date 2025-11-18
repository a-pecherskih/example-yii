<?php

namespace app\apps\Application\UseCase\Menu\FormMenuElement;

class FormMenuElementRequest
{
    public function __construct(
        public ?int $menuElementId = null
    )
    {
    }
}