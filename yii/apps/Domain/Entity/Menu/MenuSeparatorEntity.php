<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

class MenuSeparatorEntity extends MenuElementEntity
{
    public function __construct()
    {
        parent::__construct(new StringValue('Разделитель'));
    }

    function getType(): MenuType
    {
        return MenuType::Separator;
    }
}