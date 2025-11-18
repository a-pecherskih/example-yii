<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

class MenuPropertyListEntity extends MenuCompositeEntity
{
    public function __construct(private CategoryEntity $categoryEntity, private PropertyListEntity $propertyListEntity, private bool $useAllItems)
    {
        parent::__construct(new StringValue($propertyListEntity->getName()));
    }

    function getType(): MenuType
    {
        return MenuType::PropertyList;
    }

    public function getCategoryEntity(): CategoryEntity
    {
        return $this->categoryEntity;
    }

    public function getPropertyListEntity(): PropertyListEntity
    {
        return $this->propertyListEntity;
    }

    public function isUseAllItems(): bool
    {
        return $this->useAllItems;
    }
}