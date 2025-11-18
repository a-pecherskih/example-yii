<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\Entity\Filter\CatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\ValueObject\StringValue;

class MenuCategoryFilterTypeFactory extends MenuTypeFactory
{
    public function __construct(private CatalogFilterEntity $filterEntity, private ?FileEntity $image, private ?StringValue $menuName)
    {
    }

    public function getMenuElement(): MenuCatalogFilterEntity
    {
        return new MenuCatalogFilterEntity($this->filterEntity, $this->image, $this->menuName);
    }
}