<?php

namespace app\apps\Application\UseCase\Menu\DeleteMenuElement;

class DeleteMenuElementRequest
{
    public function __construct(public int $id)
    {
    }
}