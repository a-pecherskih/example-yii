<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\Entity\Filter\CatalogFilterEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

class MenuCatalogFilterEntity extends MenuCompositeEntity
{
    /**
     * @param CatalogFilterEntity $filterEntity
     * @param FileEntity|null $image
     * @param StringValue|null $name
     */
    public function __construct(private CatalogFilterEntity $filterEntity, private ?FileEntity $image, private ?StringValue $menuName)
    {
        $name = !is_null($this->menuName) ? $this->menuName : $this->filterEntity->getName();
        parent::__construct($name);
    }

    function getType(): MenuType
    {
        return MenuType::CatalogFilter;
    }

    public function getFilterEntity(): CatalogFilterEntity
    {
        return $this->filterEntity;
    }

    public function getImage(): ?FileEntity
    {
        return $this->image;
    }

    public function getMenuName(): ?string
    {
        return $this->menuName?->getValue();
    }
}