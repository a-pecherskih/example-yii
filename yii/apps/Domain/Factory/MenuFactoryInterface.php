<?php

namespace app\apps\Domain\Factory;

use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\Entity\Filter\CatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\Menu\MenuSeparatorEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Entity\Property\PropertyListItemEntity;

interface MenuFactoryInterface
{

    public function createMenuBrand(CategoryEntity $categoryEntity, bool $useAllBrands): MenuBrandEntity;

    public function createMenuBrandItem(CategoryEntity $categoryEntity, BrandEntity $brandEntity): MenuBrandItemEntity;

    public function createMenuLink(string $name, string $url): MenuLinkEntity;

    public function createMenuGroup(string $name): MenuGroupEntity;

    public function createMenuCategory(CategoryEntity $categoryEntity, ?string $allName, ?string $allLink): MenuCategoryEntity;

    public function createMenuPropertyList(CategoryEntity $categoryEntity, PropertyListEntity $propertyListEntity, bool $useAllItems): MenuPropertyListEntity;

    public function createMenuPropertyListItem(CategoryEntity $categoryEntity, PropertyListEntity $propertyListEntity, PropertyListItemEntity $propertyListItemEntity, ?FileEntity $image = null): MenuPropertyListItemEntity;

    public function createMenuCatalogFilter(CatalogFilterEntity $filterEntity, ?FileEntity $image, ?string $menuName): MenuCatalogFilterEntity;

    public function createMenuSeparator(): MenuSeparatorEntity;
}