<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

class MenuGroupEntity extends MenuCompositeEntity
{
    public function __construct(private StringValue $name)
    {
        parent::__construct($name);
    }

    function getType(): MenuType
    {
        return MenuType::Group;
    }

    public function getName(): string
    {
        return $this->name->getValue();
    }
}