<?php

namespace app\apps\Domain\Repository;

use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\Menu\MenuSeparatorEntity;
use app\apps\Domain\Entity\MenuElementEntity;

interface MenuRepositoryInterface
{
    /**
     * @return MenuElementEntity[]
     */
    public function getTreeMenuElements(): array;

    /**
     * @return MenuElementEntity[]
     */
    public function getAllMenuElements(): array;

    public function getParentMenuElements(): array;

    public function findMenuElementById(int $menuElementId, bool $withChildren = false): ?MenuElementEntity;

    public function createMenuBrand(MenuElementEntity $parent, MenuBrandEntity $menuBrandEntity): void;

    public function updateMenuBrand(int $menuElementId, MenuBrandEntity $menuBrandEntity): void;

    public function createMenuBrandItem(MenuElementEntity $parent, MenuBrandItemEntity $menuBrandItemEntity): void;

    public function updateMenuBrandItem(int $menuElementId, MenuBrandItemEntity $menuBrandItemEntity): void;

    public function createMenuLink(?MenuElementEntity $parent, MenuLinkEntity $menuLinkEntity): void;

    public function updateMenuLink(int $menuElementId, MenuLinkEntity $menuLinkEntity): void;

    public function createMenuGroup(?MenuElementEntity $parent, MenuGroupEntity $menuGroupEntity): void;

    public function updateMenuGroup(int $menuElementId, MenuGroupEntity $menuGroupEntity): void;

    public function createMenuCategory(MenuCategoryEntity $menuCategoryEntity): void;

    public function updateMenuCategory(int $menuElementId, MenuCategoryEntity $menuCategoryEntity): void;

    public function createMenuPropertyList(MenuElementEntity $parent, MenuPropertyListEntity $menuPropertyListEntity): void;

    public function updateMenuPropertyList(int $menuElementId, MenuPropertyListEntity $menuPropertyListEntity): void;

    public function createMenuPropertyListItem(MenuElementEntity $parent, MenuPropertyListItemEntity $menuPropertyListItemEntity): void;

    public function updateMenuPropertyListItem(int $menuElementId, MenuPropertyListItemEntity $menuPropertyListItemEntity): void;

    public function createMenuCatalogFilter(MenuElementEntity $parent, MenuCatalogFilterEntity $menuFilterEntity): void;

    public function updateMenuCatalogFilter(int $menuElementId, MenuCatalogFilterEntity $menuFilterEntity): void;

    public function createMenuSeparator(MenuSeparatorEntity $menuSeparatorEntity): void;

    public function updateMenuSeparator(int $menuElementId, MenuSeparatorEntity $menuSeparatorEntity): void;

    public function delete(MenuElementEntity $menuElementEntity): void;
    public function deleteChildrenElementEntity(MenuElementEntity $menuElementEntity): void;
}