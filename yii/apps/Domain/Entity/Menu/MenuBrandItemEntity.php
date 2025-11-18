<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

class MenuBrandItemEntity extends MenuElementEntity
{
    /**
     * @param CategoryEntity $categoryEntity
     * @param BrandEntity $brandEntity
     */
    public function __construct(private CategoryEntity $categoryEntity, private BrandEntity $brandEntity)
    {
        parent::__construct(new StringValue($this->brandEntity->getName()));
    }

    function getType(): MenuType
    {
        return MenuType::BrandItem;
    }

    public function getCategoryEntity(): CategoryEntity
    {
        return $this->categoryEntity;
    }

    public function getBrandEntity(): BrandEntity
    {
        return $this->brandEntity;
    }
}