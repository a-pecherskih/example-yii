<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Entity\Property\PropertyListItemEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

class MenuPropertyListItemEntity extends MenuElementEntity
{
    public function __construct(private CategoryEntity $categoryEntity, private PropertyListEntity $propertyListEntity, private PropertyListItemEntity $propertyListItemEntity, private ?FileEntity $image = null)
    {
        parent::__construct(new StringValue($propertyListItemEntity->getName()));
    }

    function getType(): MenuType
    {
        return MenuType::PropertyListItem;
    }

    public function getCategoryEntity(): CategoryEntity
    {
        return $this->categoryEntity;
    }

    public function getPropertyListEntity(): PropertyListEntity
    {
        return $this->propertyListEntity;
    }

    public function getPropertyListItemEntity(): PropertyListItemEntity
    {
        return $this->propertyListItemEntity;
    }

    public function getImage(): ?FileEntity
    {
        return $this->image;
    }
}