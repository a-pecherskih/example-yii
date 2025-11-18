<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\ValueObject\StringValue;

class MenuGroupTypeFactory extends MenuTypeFactory
{
    public function __construct(private string $name)
    {

    }

    public function getMenuElement(): MenuGroupEntity
    {
        return new MenuGroupEntity(new StringValue($this->name));
    }
}