<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\MenuElementEntity;

abstract class MenuCompositeEntity extends MenuElementEntity
{
    /**
     * @var MenuElementEntity[]
     */
    protected array $children = [];

    public function getChildren(): array
    {
        return $this->children;
    }

    /**
     * Методы добавления/удаления подобъектов.
     */
    public function addChild(MenuElementEntity $menuItem): void
    {
        $name = $menuItem->getName();
        $this->children[$name] = $menuItem;
    }

    public function removeChild(MenuElementEntity $menuItem): void
    {
        $this->children = array_filter($this->children, function ($child) use ($menuItem) {
            return $child !== $menuItem;
        });
    }
}