<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

class MenuCategoryEntity extends MenuCompositeEntity
{
    public function __construct(private CategoryEntity $categoryEntity, private StringValue $allName, private ?StringValue $allLink)
    {
        parent::__construct(new StringValue($this->categoryEntity->getName()));
    }

    function getType(): MenuType
    {
        return MenuType::Category;
    }

    public function getAllName(): ?string
    {
        return $this->allName->getValue();
    }

    public function getCategoryEntity(): CategoryEntity
    {
        return $this->categoryEntity;
    }

    public function getAllLink(): ?string
    {
        return $this->allLink?->getValue();
    }
}