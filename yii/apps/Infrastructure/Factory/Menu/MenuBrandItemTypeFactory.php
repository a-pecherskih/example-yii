<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;

class MenuBrandItemTypeFactory extends MenuTypeFactory
{
    /**
     * @param CategoryEntity $categoryEntity
     * @param BrandEntity $brandEntity
     */
    public function __construct(protected CategoryEntity $categoryEntity, protected BrandEntity $brandEntity)
    {
        //
    }


    public function getMenuElement(): MenuBrandItemEntity
    {
        return new MenuBrandItemEntity($this->categoryEntity, $this->brandEntity);
    }
}