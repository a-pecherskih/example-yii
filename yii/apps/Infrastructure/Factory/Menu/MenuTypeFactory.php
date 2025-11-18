<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\MenuElementEntity;

abstract class MenuTypeFactory
{
    abstract public function getMenuElement(): MenuElementEntity;
}