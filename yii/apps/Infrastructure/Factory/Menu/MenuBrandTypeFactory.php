<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;

class MenuBrandTypeFactory extends MenuTypeFactory
{
    /**
     * @param CategoryEntity $categoryEntity
     * @param bool $useAllBrands
     */
    public function __construct(protected CategoryEntity $categoryEntity, protected bool $useAllBrands)
    {
        //
    }


    public function getMenuElement(): MenuBrandEntity
    {
        return new MenuBrandEntity($this->categoryEntity, $this->useAllBrands);
    }
}