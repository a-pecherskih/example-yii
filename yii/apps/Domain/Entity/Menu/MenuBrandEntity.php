<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

class MenuBrandEntity extends MenuCompositeEntity
{
    /**
     * @var BrandEntity[]
     */
    private array $brands = [];

    /**
     * @param CategoryEntity $categoryEntity
     * @param bool $useAllBrands
     */
    public function __construct(private CategoryEntity $categoryEntity, private bool $useAllBrands)
    {
        parent::__construct(new StringValue('Бренды'));
    }

    function getType(): MenuType
    {
        return MenuType::Brand;
    }

    public function getCategoryEntity(): CategoryEntity
    {
        return $this->categoryEntity;
    }

    /**
     * @param BrandEntity[] $brands
     * @return void
     */
    public function setBrands(array $brands): void
    {
        $this->brands = $brands;
    }

    /**
     * @return BrandEntity[]
     */
    public function getBrands(): array
    {
        return $this->brands;
    }

    public function isUseAllBrands(): bool
    {
        return $this->useAllBrands;
    }
}