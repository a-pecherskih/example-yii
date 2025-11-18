<?php

namespace app\apps\Application\Gateway\Menu;

use app\apps\Domain\Entity\MenuElementEntity;

class MenuGatewayRequest
{
    /**
     * @param MenuElementEntity[] $menuElementsEntity
     */
    public function __construct(public array $menuElementsEntity)
    {
    }
}