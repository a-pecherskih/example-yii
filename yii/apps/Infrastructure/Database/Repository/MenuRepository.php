<?php

namespace app\apps\Infrastructure\Database\Repository;

use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuCompositeEntity;
use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\Menu\MenuSeparatorEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Factory\MenuFactoryInterface;
use app\apps\Domain\Repository\BrandRepositoryInterface;
use app\apps\Domain\Repository\CatalogFilterRepositoryInterface;
use app\apps\Domain\Repository\CatalogRepositoryInterface;
use app\apps\Domain\Repository\CategoryRepositoryInterface;
use app\apps\Domain\Repository\FileRepositoryInterface;
use app\apps\Domain\Repository\MenuRepositoryInterface;
use app\apps\Domain\Repository\PropertyRepositoryInterface;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementBrandItemRecord;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementBrandRecord;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementCatalogFilterRecord;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementCategoryRecord;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementGroupRecord;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementLinkRecord;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementPropertyListItemRecord;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementPropertyListRecord;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementRecord;
use yii\db\Exception;

class MenuRepository extends BaseRepository implements MenuRepositoryInterface
{
    public function __construct(
        private MenuFactoryInterface             $factory,
        private CategoryRepositoryInterface      $categoryRepository,
        private BrandRepositoryInterface         $brandRepository,
        private CatalogFilterRepositoryInterface $filterRepository,
        private PropertyRepositoryInterface      $propertyRepository,
        private CatalogRepositoryInterface       $catalogRepository,
        private FileRepositoryInterface          $fileRepository
    )
    {
    }

    /**
     * @return MenuElementEntity[]
     * @throws \Exception
     */
    public function getTreeMenuElements(): array
    {
        $menuElementsRecord = MenuElementRecord::find()
            ->where(['active' => 1])
            ->orderBy(['parent_menu_element_id' => SORT_ASC, 'sort' => SORT_ASC])
            ->all();

        return $this->buildTree($menuElementsRecord);
    }

    /**
     * @return MenuElementEntity[]
     * @throws \Exception
     */
    public function getAllMenuElements(): array
    {
        $menuElementRecords = MenuElementRecord::find()
            ->orderBy(['parent_menu_element_id' => SORT_ASC, 'sort' => SORT_ASC])
            ->all();

        $entities = [];

        foreach ($menuElementRecords as $menuElementRecord) {
            $entities[] = $this->getMenuElementTypeByType($menuElementRecord);
        }

        return $entities;
    }


    public function getParentMenuElements(): array
    {
        $menuElementRecords = MenuElementRecord::find()
            ->where(['in', 'type', [MenuType::Category->name, MenuType::Category->name, MenuType::PropertyList->name, MenuType::Brand->name]])
            ->orderBy(['parent_menu_element_id' => SORT_ASC, 'sort' => SORT_ASC])
            ->all();

        $entities = [];

        foreach ($menuElementRecords as $menuElementRecord) {
            $entities[] = $this->getMenuElementTypeByType($menuElementRecord);
        }

        return $entities;
    }

    /**
     * @throws \Exception
     */
    public function findMenuElementById(int $menuElementId, bool $withChildren = false): ?MenuElementEntity
    {
        $query = MenuElementRecord::find()
            ->where(['id' => $menuElementId]);

        if ($withChildren) {
            $query->with('children');
        }

        $menuElementsRecord = $query->one();

        if (is_null($menuElementsRecord)) return null;

        return $this->getMenuElementTypeByType($menuElementsRecord);
    }

    /**
     * @param MenuElementRecord[] $menuElementsRecords
     * @param ?int $parentId
     * @return MenuElementEntity[]
     * @throws \Exception
     */
    private function buildTree(array &$menuElementsRecords, ?int $parentId = null): array
    {
        $result = [];

        /** @var MenuElementRecord $menuElementRecord */
        foreach ($menuElementsRecords as &$menuElementRecord) {
            if ($menuElementRecord->parent_menu_element_id != $parentId) continue;

            /** @var MenuElementEntity[] $children */
            $children = self::buildTree($menuElementsRecords, $menuElementRecord->id);

            $menuElementEntity = $this->getMenuElementTypeByType($menuElementRecord);

            if ($menuElementEntity instanceof MenuCompositeEntity && count($children) > 0) {
                foreach ($children as $child) {
                    $menuElementEntity->addChild($child);
                }
            }

            if (!is_null($menuElementEntity)) {
                $result[] = $menuElementEntity;
            }

            unset($menuElementRecord);
        }

        return $result;
    }

    /**
     * @throws \Exception
     */
    private function getMenuElementTypeByType(MenuElementRecord $menuElementBaseRecord): ?MenuElementEntity
    {
        $record = match ($menuElementBaseRecord->getType()) {
            MenuType::Category => MenuElementCategoryRecord::class,
            MenuType::Brand => MenuElementBrandRecord::class,
            MenuType::BrandItem => MenuElementBrandItemRecord::class,
            MenuType::Group => MenuElementGroupRecord::class,
            MenuType::Link => MenuElementLinkRecord::class,
            MenuType::CatalogFilter => MenuElementCatalogFilterRecord::class,
            MenuType::PropertyList => MenuElementPropertyListRecord::class,
            MenuType::PropertyListItem => MenuElementPropertyListItemRecord::class,
            MenuType::Separator => MenuElementRecord::class,
            default => throw new \Exception("Unsupported menu element type"),
        };

        if ($menuElementBaseRecord->getType() == MenuType::Separator) {
            $menuElementTypeRecord = $menuElementBaseRecord;
        } else {
            $menuElementTypeRecord = $record::find()->where(['menu_element_id' => $menuElementBaseRecord->id])->one();
        }

        //Удаляем элемент меню, если не найден запись по типу
        if (is_null($menuElementTypeRecord)) {
            $this->deleteMenuElementById($menuElementBaseRecord->id);
            return null;
        }


        switch ($menuElementBaseRecord->getType()) {
            case MenuType::Category:
                /** @var MenuElementCategoryRecord $menuElementTypeRecord */
                $categoryEntity = $this->categoryRepository->findById($menuElementTypeRecord->category_id);

                if (!$this->catalogRepository->checkProductsByCategory($categoryEntity)) {
                    return null;
                }

                $menuElementEntity = $this->factory->createMenuCategory($categoryEntity, $menuElementTypeRecord->all_name, $menuElementTypeRecord->all_link);
                break;
            case MenuType::Brand:
                /** @var MenuElementBrandRecord $menuElementTypeRecord */
                $categoryEntity = $this->categoryRepository->findById($menuElementTypeRecord->category_id);
                $menuElementEntity = $this->factory->createMenuBrand($categoryEntity, $menuElementTypeRecord->use_all_brands);

//                if ($menuElementTypeRecord->use_all_brands) {
//                    $brandEntities = $this->brandRepository->getByCategory($categoryEntity);
//                    $menuElementEntity->setBrands($brandEntities);
//                }
                if (!$menuElementTypeRecord->use_all_brands && count($menuElementBaseRecord->children) > 0) {
                    foreach ($menuElementBaseRecord->children as $childRecord) {
                        $childMenuEntity = $this->getMenuElementTypeByType($childRecord);
                        $menuElementEntity->addChild($childMenuEntity);
                    }
                }

                break;
            case MenuType::BrandItem:
                /** @var MenuElementBrandItemRecord $menuElementTypeRecord */
                $categoryEntity = $this->categoryRepository->findById($menuElementTypeRecord->category_id);
                $brandEntity = $this->brandRepository->findById($menuElementTypeRecord->brand_id);

                $menuElementEntity = $this->factory->createMenuBrandItem($categoryEntity, $brandEntity);
                break;
            case MenuType::Group:
                /** @var MenuElementGroupRecord $menuElementTypeRecord */
                $menuElementEntity = $this->factory->createMenuGroup($menuElementTypeRecord->name);
                break;
            case MenuType::Link:
                /** @var MenuElementLinkRecord $menuElementTypeRecord */
                $menuElementEntity = $this->factory->createMenuLink($menuElementTypeRecord->name, $menuElementTypeRecord->url);
                break;
            case MenuType::CatalogFilter:
                /** @var MenuElementCatalogFilterRecord $menuElementTypeRecord */
                $filterEntity = $this->filterRepository->findById($menuElementTypeRecord->catalog_filter_id);

                $fileEntity = null;
                if (!is_null($menuElementTypeRecord->image)) {
                    $fileEntity = $this->fileRepository->findById($menuElementTypeRecord->image);
                }

                $menuElementEntity = $this->factory->createMenuCatalogFilter(filterEntity: $filterEntity, image: $fileEntity, menuName: $menuElementTypeRecord->name);
                break;
            case MenuType::PropertyList:
                /** @var MenuElementPropertyListRecord $menuElementTypeRecord */
                $categoryEntity = $this->categoryRepository->findById($menuElementTypeRecord->category_id);
                /** @var PropertyListEntity $propertyEntity */
                $propertyEntity = $this->propertyRepository->findById($menuElementTypeRecord->property_list_id);
//                $propertyEntity = $this->propertyRepository->findByIdByCategory($menuElementTypeRecord->property_list_id, $categoryEntity, $menuElementTypeRecord->use_all_items);

                $menuElementEntity = $this->factory->createMenuPropertyList($categoryEntity, $propertyEntity, $menuElementTypeRecord->use_all_items);

                if ($menuElementTypeRecord->use_all_items) {
//                    if (count($propertyEntity->getAvailableValues()) === 0) return null;
                } else {
                    if (count($menuElementBaseRecord->children) > 0) {
                        foreach ($menuElementBaseRecord->children as $childRecord) {
                            $childMenuEntity = $this->getMenuElementTypeByType($childRecord);
                            $menuElementEntity->addChild($childMenuEntity);
                        }
                    }
                }

                break;
            case MenuType::PropertyListItem:
                /** @var MenuElementPropertyListItemRecord $menuElementTypeRecord */
                $categoryEntity = $this->categoryRepository->findById($menuElementTypeRecord->category_id);
                /** @var PropertyListEntity $propertyEntity */
                $propertyEntity = $this->propertyRepository->findByIdByCategory($menuElementTypeRecord->property_list_id, $categoryEntity, false);
                $propertyListItemEntity = $this->propertyRepository->getListItemsByIds((array)$menuElementTypeRecord->property_list_item_id, $propertyEntity)[0];

                $fileEntity = null;
                if (!is_null($menuElementTypeRecord->image)) {
                    $fileEntity = $this->fileRepository->findById($menuElementTypeRecord->image);
                }

                $menuElementEntity = $this->factory->createMenuPropertyListItem(categoryEntity: $categoryEntity, propertyListEntity: $propertyEntity, propertyListItemEntity: $propertyListItemEntity, image: $fileEntity);
                break;
            case MenuType::Separator:
                $menuElementEntity = $this->factory->createMenuSeparator();
                break;
            default:
                throw new \Exception('Not found Menu element type');

        }

        $this->setIdToEntityFromModel($menuElementEntity, $menuElementTypeRecord);

        $menuElementEntity->setBaseElementId($menuElementBaseRecord->id);
        $menuElementEntity->setSort($menuElementBaseRecord->sort);
        $menuElementEntity->setActive($menuElementBaseRecord->active);
        $menuElementEntity->setParentElementId($menuElementBaseRecord->parent_menu_element_id);

        $iconEntity = null;
        if (!is_null($menuElementBaseRecord->icon)) {
            $iconEntity = $this->fileRepository->findById($menuElementBaseRecord->icon);
        }
        $menuElementEntity->setIcon($iconEntity);

        return $menuElementEntity;
    }

    /**
     * /Удаляем элемент меню, если не найден запись по типу
     * - т.к запись могла удалиться по CASCADE
     *
     * @param int $id
     * @return void
     */
    private function deleteMenuElementById(int $id): void
    {
        MenuElementRecord::deleteAll(['id' => $id]);
    }

    /**
     * @throws \Exception
     */
    private function getMenuElementTypeIdByClass(MenuElementEntity $menuElementTypeEntity): int
    {
        $record = match (get_class($menuElementTypeEntity)) {
            MenuCategoryEntity::class => MenuElementCategoryRecord::class,
            MenuBrandEntity::class => MenuElementBrandRecord::class,
            MenuGroupEntity::class => MenuElementGroupRecord::class,
            MenuLinkEntity::class => MenuElementLinkRecord::class,
            MenuCatalogFilterEntity::class => MenuElementCatalogFilterRecord::class,
            MenuPropertyListEntity::class => MenuElementPropertyListRecord::class,
            default => throw new \Exception("Unsupported menu element type"),
        };

        return $record::find()->where(['id' => $menuElementTypeEntity->getId()])->one()->menu_element_id;
    }

    /**
     * @throws Exception
     */
    private function createMenuElementRecord(MenuType $type, MenuElementEntity $menuElementEntity, ?MenuElementEntity $parent = null): MenuElementRecord
    {
        $menuElementRecord = new MenuElementRecord();
        $menuElementRecord->type = $type->name;
        $menuElementRecord->active = $menuElementEntity->isActive();
        $menuElementRecord->sort = $menuElementEntity->getSort();
        $menuElementRecord->icon = $menuElementEntity->getIcon()?->getId();

        if (!is_null($parent)) {
            $menuElementRecord->parent_menu_element_id = $this->getMenuElementTypeIdByClass($parent);
        }

        $menuElementRecord->save();

        return $menuElementRecord;
    }

    public function createMenuBrand(MenuElementEntity $parent, MenuBrandEntity $menuBrandEntity): void
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $menuElement = $this->createMenuElementRecord(MenuType::Brand, $menuBrandEntity, $parent);

            $menuBrandRecord = new MenuElementBrandRecord();
            $menuBrandRecord->menu_element_id = $menuElement->id;
            $menuBrandRecord->category_id = $menuBrandEntity->getCategoryEntity()->getId();
            $menuBrandRecord->use_all_brands = $menuBrandEntity->isUseAllBrands();
            $menuBrandRecord->save();

            $this->setIdToEntityFromModel($menuBrandEntity, $menuBrandRecord);
            $menuBrandEntity->setBaseElementId($menuElement->id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }


    public function createMenuBrandItem(MenuElementEntity $parent, MenuBrandItemEntity $menuBrandItemEntity): void
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $menuElement = $this->createMenuElementRecord(MenuType::BrandItem, $menuBrandItemEntity, $parent);

            $menuBrandItemRecord = new MenuElementBrandItemRecord();
            $menuBrandItemRecord->menu_element_id = $menuElement->id;
            $menuBrandItemRecord->category_id = $menuBrandItemEntity->getCategoryEntity()->getId();
            $menuBrandItemRecord->brand_id = $menuBrandItemEntity->getBrandEntity()->getId();
            $menuBrandItemRecord->save();

            $this->setIdToEntityFromModel($menuBrandItemEntity, $menuBrandItemRecord);
            $menuBrandItemEntity->setBaseElementId($menuElement->id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function createMenuLink(?MenuElementEntity $parent, MenuLinkEntity $menuLinkEntity): void
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $menuElement = $this->createMenuElementRecord(MenuType::Link, $menuLinkEntity, $parent);

            $menuElementLinkRecord = new MenuElementLinkRecord();
            $menuElementLinkRecord->name = $menuLinkEntity->getName();
            $menuElementLinkRecord->url = $menuLinkEntity->getUrl()->getValue();
            $menuElementLinkRecord->menu_element_id = $menuElement->id;
            $menuElementLinkRecord->save();

            $this->setIdToEntityFromModel($menuLinkEntity, $menuElementLinkRecord);
            $menuLinkEntity->setBaseElementId($menuElement->id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function createMenuGroup(?MenuElementEntity $parent, MenuGroupEntity $menuGroupEntity): void
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $menuElement = $this->createMenuElementRecord(MenuType::Group, $menuGroupEntity, $parent);

            $menuGroupRecord = new MenuElementGroupRecord();
            $menuGroupRecord->name = $menuGroupEntity->getName();
            $menuGroupRecord->menu_element_id = $menuElement->id;
            $menuGroupRecord->save();

            $this->setIdToEntityFromModel($menuGroupEntity, $menuGroupRecord);
            $menuGroupEntity->setBaseElementId($menuElement->id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function createMenuCategory(MenuCategoryEntity $menuCategoryEntity): void
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $menuElement = $this->createMenuElementRecord(MenuType::Category, $menuCategoryEntity, $menuCategoryEntity->getIcon());

            $menuCategoryRecord = new MenuElementCategoryRecord();
            $menuCategoryRecord->category_id = $menuCategoryEntity->getCategoryEntity()->getId();
            $menuCategoryRecord->menu_element_id = $menuElement->id;
            $menuCategoryRecord->all_name = $menuCategoryEntity->getAllName();
            $menuCategoryRecord->all_link = $menuCategoryEntity->getAllLink();
            $menuCategoryRecord->save();

            $this->setIdToEntityFromModel($menuCategoryEntity, $menuCategoryRecord);
            $menuCategoryEntity->setBaseElementId($menuElement->id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function createMenuPropertyList(MenuElementEntity $parent, MenuPropertyListEntity $menuPropertyListEntity): void
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $menuElement = $this->createMenuElementRecord(MenuType::PropertyList, $menuPropertyListEntity, $parent);

            $menuPropertyListRecord = new MenuElementPropertyListRecord();
            $menuPropertyListRecord->category_id = $menuPropertyListEntity->getCategoryEntity()->getId();
            $menuPropertyListRecord->property_list_id = $menuPropertyListEntity->getPropertyListEntity()->getId();
            $menuPropertyListRecord->menu_element_id = $menuElement->id;
            $menuPropertyListRecord->use_all_items = $menuPropertyListEntity->isUseAllItems();
            $menuPropertyListRecord->save();

            $this->setIdToEntityFromModel($menuPropertyListEntity, $menuPropertyListRecord);
            $menuPropertyListEntity->setBaseElementId($menuElement->id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function createMenuPropertyListItem(MenuElementEntity $parent, MenuPropertyListItemEntity $menuPropertyListItemEntity): void
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $menuElement = $this->createMenuElementRecord(MenuType::PropertyListItem, $menuPropertyListItemEntity, $parent);

            $menuPropertyListRecord = new MenuElementPropertyListItemRecord();
            $menuPropertyListRecord->menu_element_id = $menuElement->id;
            $menuPropertyListRecord->category_id = $menuPropertyListItemEntity->getCategoryEntity()->getId();
            $menuPropertyListRecord->property_list_id = $menuPropertyListItemEntity->getPropertyListEntity()->getId();
            $menuPropertyListRecord->property_list_item_id = $menuPropertyListItemEntity->getPropertyListItemEntity()->getId();
            $menuPropertyListRecord->image = $menuPropertyListItemEntity->getImage()?->getId();
            $menuPropertyListRecord->save();

            $this->setIdToEntityFromModel($menuPropertyListItemEntity, $menuPropertyListRecord);
            $menuPropertyListItemEntity->setBaseElementId($menuElement->id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    private function updateCommonFields(int $baseMenuElementId, MenuElementEntity $menuElementEntity): void
    {
        $menuElementRecord = MenuElementRecord::findOne(['id' => $baseMenuElementId]);

        $menuElementRecord->sort = $menuElementEntity->getSort();
        $menuElementRecord->active = $menuElementEntity->isActive();

        if (!is_null($menuElementEntity->getParentElementId())) {
            $menuElementRecord->parent_menu_element_id = $menuElementEntity->getParentElementId();
        }

        if (!is_null($menuElementEntity->getIcon())) {
            $menuElementRecord->icon = $menuElementEntity->getIcon()->getId();
        }

        $menuElementRecord->update();
    }

    public function updateMenuGroup(int $menuElementId, MenuGroupEntity $menuGroupEntity): void
    {
        $record = MenuElementGroupRecord::findOne(['menu_element_id' => $menuElementId]);
        $record->name = $menuGroupEntity->getName();
        $record->update();

        $this->updateCommonFields($record->menu_element_id, $menuGroupEntity);
    }

    public function updateMenuBrand(int $menuElementId, MenuBrandEntity $menuBrandEntity): void
    {
        $record = MenuElementBrandRecord::findOne(['menu_element_id' => $menuElementId]);
        $record->use_all_brands = $menuBrandEntity->isUseAllBrands();
        $record->update();

        $this->updateCommonFields($record->menu_element_id, $menuBrandEntity);
    }

    public function updateMenuBrandItem(int $menuElementId, MenuBrandItemEntity $menuBrandItemEntity): void
    {
        $record = MenuElementBrandItemRecord::findOne(['menu_element_id' => $menuElementId]);
        $record->brand_id = $menuBrandItemEntity->getBrandEntity()->getId();
        $record->update();

        $this->updateCommonFields($menuElementId, $menuBrandItemEntity);
    }

    public function updateMenuLink(int $menuElementId, MenuLinkEntity $menuLinkEntity): void
    {
        $record = MenuElementLinkRecord::findOne(['menu_element_id' => $menuElementId]);
        $record->name = $menuLinkEntity->getName();
        $record->url = $menuLinkEntity->getUrl()->getValue();
        $record->update();

        $this->updateCommonFields($menuElementId, $menuLinkEntity);
    }

    public function updateMenuCategory(int $menuElementId, MenuCategoryEntity $menuCategoryEntity): void
    {
        $record = MenuElementCategoryRecord::findOne(['menu_element_id' => $menuElementId]);
        $record->all_name = $menuCategoryEntity->getAllName();
        $record->all_link = $menuCategoryEntity->getAllLink();
        $record->update();

        $this->updateCommonFields($menuElementId, $menuCategoryEntity);
    }

    public function updateMenuPropertyList(int $menuElementId, MenuPropertyListEntity $menuPropertyListEntity): void
    {
        $record = MenuElementPropertyListRecord::findOne(['menu_element_id' => $menuElementId]);
        $record->use_all_items = $menuPropertyListEntity->isUseAllItems();
        $record->update();

        $this->updateCommonFields($menuElementId, $menuPropertyListEntity);
    }

    public function updateMenuPropertyListItem(int $menuElementId, MenuPropertyListItemEntity $menuPropertyListItemEntity): void
    {
        $record = MenuElementPropertyListItemRecord::findOne(['menu_element_id' => $menuElementId]);

        if (!is_null($menuPropertyListItemEntity->getImage())) {
            $record->image = $menuPropertyListItemEntity->getImage()->getId();
        }

        $record->update();

        $this->updateCommonFields($menuElementId, $menuPropertyListItemEntity);
    }

    public function createMenuCatalogFilter(MenuElementEntity $parent, MenuCatalogFilterEntity $menuFilterEntity): void
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $menuElement = $this->createMenuElementRecord(MenuType::CatalogFilter, $menuFilterEntity, $parent);

            $menuFilterRecord = new MenuElementCatalogFilterRecord();
            $menuFilterRecord->menu_element_id = $menuElement->id;
            $menuFilterRecord->catalog_filter_id = $menuFilterEntity->getFilterEntity()->getId();
            $menuFilterRecord->name = $menuFilterEntity->getName();
            $menuFilterRecord->image = $menuFilterEntity->getImage()?->getId();
            $menuFilterRecord->save();

            $this->setIdToEntityFromModel($menuFilterEntity, $menuFilterRecord);
            $menuFilterEntity->setBaseElementId($menuElement->id);

            $transaction->commit();
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function updateMenuCatalogFilter(int $menuElementId, MenuCatalogFilterEntity $menuFilterEntity): void
    {
        $menuFilterRecord = MenuElementCatalogFilterRecord::findOne(['menu_element_id' => $menuElementId]);
        $menuFilterRecord->catalog_filter_id = $menuFilterEntity->getFilterEntity()->getId();
        $menuFilterRecord->name = $menuFilterEntity->getMenuName();
        $menuFilterRecord->image = $menuFilterEntity->getImage()?->getId();
        $menuFilterRecord->save();

        $this->updateCommonFields($menuElementId, $menuFilterEntity);
    }

    public function createMenuSeparator(MenuSeparatorEntity $menuSeparatorEntity): void
    {
        $this->createMenuElementRecord(MenuType::Separator, $menuSeparatorEntity);
    }

    public function updateMenuSeparator(int $menuElementId, MenuSeparatorEntity $menuSeparatorEntity): void
    {
        $this->updateCommonFields($menuElementId, $menuSeparatorEntity);
    }

    public function delete(MenuElementEntity $menuElementEntity): void
    {
        $iconId = $menuElementEntity->getIcon()?->getId();
        $imageId = null;

        if ($menuElementEntity instanceof MenuPropertyListItemEntity) {
            $imageId = $menuElementEntity->getImage()?->getId();
        }
        if ($menuElementEntity instanceof MenuCatalogFilterEntity) {
            $imageId = $menuElementEntity->getImage()?->getId();
        }

        if (!is_null($iconId)) {
            $this->fileRepository->deleteById($iconId);
        }
        if (!is_null($imageId)) {
            $this->fileRepository->deleteById($imageId);
        }

        $childrenMenuElements = MenuElementRecord::findAll(['parent_menu_element_id' => $menuElementEntity->getBaseElementId()]);

        /** @var MenuElementRecord $childrenMenuElement */
        foreach ($childrenMenuElements as $childrenMenuElementRecord) {
            $childrenMenuElementEntity = $this->getMenuElementTypeByType($childrenMenuElementRecord);
            $this->delete($childrenMenuElementEntity);
        }

        MenuElementRecord::deleteAll(['id' => $menuElementEntity->getBaseElementId()]);
    }

    public function deleteChildrenElementEntity(MenuElementEntity $menuElementEntity): void
    {
        $childrenMenuElements = MenuElementRecord::findAll(['parent_menu_element_id' => $menuElementEntity->getBaseElementId()]);

        /** @var MenuElementRecord $childrenMenuElement */
        foreach ($childrenMenuElements as $childrenMenuElementRecord) {
            $childrenMenuElementEntity = $this->getMenuElementTypeByType($childrenMenuElementRecord);
            $this->delete($childrenMenuElementEntity);
        }
    }
}