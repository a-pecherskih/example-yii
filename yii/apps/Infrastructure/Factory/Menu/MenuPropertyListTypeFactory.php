<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;

class MenuPropertyListTypeFactory extends MenuTypeFactory
{
    public function __construct(private CategoryEntity $categoryEntity, private PropertyListEntity $propertyListEntity, private bool $useAllItems)
    {
    }

    public function getMenuElement(): MenuPropertyListEntity
    {
        return new MenuPropertyListEntity($this->categoryEntity, $this->propertyListEntity, $this->useAllItems);
    }
}