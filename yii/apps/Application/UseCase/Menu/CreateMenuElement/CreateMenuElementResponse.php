<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

use app\apps\Domain\Entity\MenuElementEntity;

class CreateMenuElementResponse
{
    public function __construct(public MenuElementEntity $menuElementEntity)
    {
    }
}