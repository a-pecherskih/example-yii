<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\Menu\MenuSeparatorEntity;

class MenuSeparatorFactory extends MenuTypeFactory
{
    public function __construct()
    {
    }

    public function getMenuElement(): MenuSeparatorEntity
    {
        return new MenuSeparatorEntity();
    }
}