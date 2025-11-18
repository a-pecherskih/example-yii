<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

class UpdateMenuElement_GroupRequest extends UpdateMenuElementRequest
{
    public function __construct(public string $name)
    {
    }
}