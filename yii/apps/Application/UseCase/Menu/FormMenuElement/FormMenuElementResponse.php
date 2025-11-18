<?php

namespace app\apps\Application\UseCase\Menu\FormMenuElement;

use app\apps\Domain\Entity\MenuElementEntity;

class FormMenuElementResponse
{
    protected ?MenuElementEntity $menuElement = null;

    public function getMenuElement(): ?MenuElementEntity
    {
        return $this->menuElement;
    }

    public function setMenuElement(?MenuElementEntity $menuElement): void
    {
        $this->menuElement = $menuElement;
    }
}