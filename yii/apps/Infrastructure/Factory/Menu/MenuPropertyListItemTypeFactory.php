<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Entity\Property\PropertyListItemEntity;

class MenuPropertyListItemTypeFactory extends MenuTypeFactory
{
    public function __construct(private CategoryEntity $categoryEntity, private PropertyListEntity $propertyListEntity, private PropertyListItemEntity $propertyListItemEntity, private ?FileEntity $image)
    {
    }

    public function getMenuElement(): MenuPropertyListItemEntity
    {
        return new MenuPropertyListItemEntity($this->categoryEntity, $this->propertyListEntity, $this->propertyListItemEntity, $this->image);
    }
}