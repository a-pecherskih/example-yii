<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayInterface;
use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewaySaveRequest;
use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Entity\Property\PropertyListItemEntity;
use app\apps\Domain\Factory\MenuFactoryInterface;
use app\apps\Domain\Repository\BrandRepositoryInterface;
use app\apps\Domain\Repository\CatalogFilterRepositoryInterface;
use app\apps\Domain\Repository\FileRepositoryInterface;
use app\apps\Domain\Repository\MenuRepositoryInterface;
use app\apps\Domain\Repository\PropertyRepositoryInterface;
use yii\web\UploadedFile;

class UpdateMenuElementUseCase
{
    public function __construct(
        private MenuFactoryInterface             $factory,
        private MenuRepositoryInterface          $repository,
        private CatalogFilterRepositoryInterface $catalogFilterRepository,
        private PropertyRepositoryInterface      $propertyRepository,
        private BrandRepositoryInterface         $brandRepository,
        private UploadedFileGatewayInterface     $fileGateway,
        private FileRepositoryInterface          $fileRepository
    )
    {
    }

    public function __invoke(UpdateMenuElementRequest $request): void
    {
        $menuElementEntity = $this->repository->findMenuElementById($request->getMenuElementId());

        match ($request::class) {
            UpdateMenuElement_CategoryRequest::class => $this->updateMenuCategory($request, $menuElementEntity),
            UpdateMenuElement_PropertyRequest::class => $this->updateMenuPropertyList($request, $menuElementEntity),
            UpdateMenuElement_PropertyListItemRequest::class => $this->updateMenuPropertyListItem($request, $menuElementEntity),
            UpdateMenuElement_BrandRequest::class => $this->updateMenuBrand($request, $menuElementEntity),
            UpdateMenuElement_BrandItemRequest::class => $this->updateMenuBrandItem($request, $menuElementEntity),
            UpdateMenuElement_LinkRequest::class => $this->updateMenuLink($request, $menuElementEntity),
            UpdateMenuElement_GroupRequest::class => $this->updateMenuGroup($request, $menuElementEntity),
            UpdateMenuElement_CatalogFilterRequest::class => $this->updateMenuCatalogFilter($request, $menuElementEntity),
            UpdateMenuElement_SeparatorRequest::class => $this->updateMenuSeparator($request, $menuElementEntity),
            default => throw new \Exception('Menu type not found')
        };
    }

    private function fillCommonFields(UpdateMenuElementRequest $request, MenuElementEntity $menuElementEntity): void
    {
        // Общие поля
        $menuElementEntity->setSort($request->getSort());
        $menuElementEntity->setActive($request->isActive());
        $menuElementEntity->setParentElementId($request->getParentId());

        if ($request->getIcon() instanceof UploadedFile) {
            $fileGatewayRequest = new UploadedFileGatewaySaveRequest($request->getIcon());
            $fileEntity = $this->fileGateway->saveMenuElementFile($fileGatewayRequest)->fileEntity;

            if (!is_null($fileEntity)) {
                $this->fileRepository->create($fileEntity);
            }

            $menuElementEntity->setIcon($fileEntity);
        }
    }

    /**
     * @param UpdateMenuElement_CategoryRequest $request
     * @param MenuCategoryEntity $existMenuElementEntity
     * @return void
     */
    private function updateMenuCategory(UpdateMenuElement_CategoryRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        $menuElementEntity = $this->factory->createMenuCategory($existMenuElementEntity->getCategoryEntity(), $request->allName, $request->allLink);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->updateMenuCategory($request->getMenuElementId(), $menuElementEntity);

    }

    /**
     * @param UpdateMenuElement_PropertyRequest $request
     * @param MenuPropertyListEntity $existMenuElementEntity
     * @return void
     */
    private function updateMenuPropertyList(UpdateMenuElement_PropertyRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        /** @var MenuPropertyListEntity $existMenuElementEntity */
        $existMenuElementEntity = $this->repository->findMenuElementById($request->getMenuElementId(), true);

        $menuElementEntity = $this->factory->createMenuPropertyList($existMenuElementEntity->getCategoryEntity(), $existMenuElementEntity->getPropertyListEntity(), $request->useAllItems);

        $this->fillCommonFields($request, $menuElementEntity);

        //Удаляем выбранные конкретные элементы, если изменился чекбокс
        if ($request->useAllItems && !$existMenuElementEntity->isUseAllItems()) {
            $this->repository->deleteChildrenElementEntity($existMenuElementEntity);
        }
        //Обновляем список
        if (!$request->useAllItems) {
            /** @var PropertyListEntity $propertyListEntity */
            $propertyListEntity = $this->propertyRepository->findById($existMenuElementEntity->getPropertyListEntity()->getId(), $request->listItemIds);

            $newIds = [];
            /** @var PropertyListItemEntity $availableValue */
            foreach ($propertyListEntity->getAvailableValues() as $availableValue) {
                $newIds[$availableValue->getId()] = true;
            }

            /** @var MenuPropertyListItemEntity $childMenuEntity */
            foreach ($existMenuElementEntity->getChildren() as $childMenuEntity) {
                $itemId = $childMenuEntity->getPropertyListItemEntity()->getId();
                if (!isset($newIds[$itemId])) {
                    $this->repository->delete($childMenuEntity);
                } else {
                    unset($newIds[$itemId]);
                }
            }

            /** @var PropertyListItemEntity $propertyListItemEntity */
            foreach ($propertyListEntity->getAvailableValues() as $propertyListItemEntity) {
                if (!isset($newIds[$propertyListItemEntity->getId()])) continue;

                $menuListItemEntity = $this->factory->createMenuPropertyListItem($existMenuElementEntity->getCategoryEntity(), $existMenuElementEntity->getPropertyListEntity(), $propertyListItemEntity);
                $this->repository->createMenuPropertyListItem($existMenuElementEntity, $menuListItemEntity);
            }
        }

        $this->repository->updateMenuPropertyList($request->getMenuElementId(), $menuElementEntity);
    }

    /**
     * @param UpdateMenuElement_PropertyListItemRequest $request
     * @param MenuPropertyListItemEntity $existMenuElementEntity
     * @return void
     */
    private function updateMenuPropertyListItem(UpdateMenuElement_PropertyListItemRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        $fileEntity = null;
        if ($request->image instanceof UploadedFile) {
            $fileGatewayRequest = new UploadedFileGatewaySaveRequest($request->image);
            $fileEntity = $this->fileGateway->saveMenuElementFile($fileGatewayRequest)->fileEntity;

            if (!is_null($fileEntity)) {
                $this->fileRepository->create($fileEntity);
            }
        }

        /** @var MenuPropertyListItemEntity $menuElementEntity */
        $menuElementEntity = $this->factory->createMenuPropertyListItem(
            categoryEntity: $existMenuElementEntity->getCategoryEntity(),
            propertyListEntity: $existMenuElementEntity->getPropertyListEntity(),
            propertyListItemEntity: $existMenuElementEntity->getPropertyListItemEntity(),
            image: $fileEntity
        );

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->updateMenuPropertyListItem($request->getMenuElementId(), $menuElementEntity);
    }

    /**
     * @param UpdateMenuElement_BrandRequest $request
     * @param MenuBrandEntity $existMenuElementEntity
     * @return void
     */
    private function updateMenuBrand(UpdateMenuElement_BrandRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        /** @var MenuBrandEntity $existMenuElementEntity */
        $existMenuElementEntity = $this->repository->findMenuElementById($request->getMenuElementId(), true);

        $menuElementEntity = $this->factory->createMenuBrand($existMenuElementEntity->getCategoryEntity(), $request->useAllItems);

        $this->fillCommonFields($request, $menuElementEntity);

        //Удаляем выбранные конкретные элементы, если изменился чекбокс
        if ($request->useAllItems && !$existMenuElementEntity->isUseAllBrands()) {
            $this->repository->deleteChildrenElementEntity($existMenuElementEntity);
        }
        //Обновляем список
        if (!$request->useAllItems) {
            $brandEntities = $this->brandRepository->findByIds($request->brandItemIds);

            $newIds = [];
            /** @var BrandEntity $brandEntity */
            foreach ($brandEntities as $brandEntity) {
                $newIds[$brandEntity->getId()] = true;
            }

            /** @var MenuBrandItemEntity $childMenuEntity */
            foreach ($existMenuElementEntity->getChildren() as $childMenuEntity) {
                $itemId = $childMenuEntity->getBrandEntity()->getId();
                if (!isset($newIds[$itemId])) {
                    $this->repository->delete($childMenuEntity);
                } else {
                    unset($newIds[$itemId]);
                }
            }

            /** @var BrandEntity $brandEntity */
            foreach ($brandEntities as $brandEntity) {
                if (!isset($newIds[$brandEntity->getId()])) continue;

                $menuBrandItem = $this->factory->createMenuBrandItem($existMenuElementEntity->getCategoryEntity(), $brandEntity);
                $this->repository->createMenuBrandItem($existMenuElementEntity, $menuBrandItem);
            }
        }

        $this->repository->updateMenuBrand($request->getMenuElementId(), $menuElementEntity);
    }

    /**
     * @param UpdateMenuElement_BrandItemRequest $request
     * @param MenuBrandItemEntity $existMenuElementEntity
     * @return void
     */
    private function updateMenuBrandItem(UpdateMenuElement_BrandItemRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        $brandEntity = $existMenuElementEntity->getBrandEntity();
        if ($brandEntity->getId() != $request->brandId) {
            $brandEntity = $this->brandRepository->findById($request->brandId);
        }

        $menuElementEntity = $this->factory->createMenuBrandItem($existMenuElementEntity->getCategoryEntity(), $brandEntity);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->updateMenuBrandItem($request->getMenuElementId(), $menuElementEntity);
    }

    /**
     * @param UpdateMenuElement_LinkRequest $request
     * @param MenuLinkEntity $existMenuElementEntity
     * @return void
     */
    private function updateMenuLink(UpdateMenuElement_LinkRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        $menuElementEntity = $this->factory->createMenuLink(name: $request->name, url: $request->link);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->updateMenuLink($request->getMenuElementId(), $menuElementEntity);
    }

    private function updateMenuGroup(UpdateMenuElement_GroupRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        $menuElementEntity = $this->factory->createMenuGroup(name: $request->name);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->updateMenuGroup($request->getMenuElementId(), $menuElementEntity);
    }

    private function updateMenuSeparator(UpdateMenuElement_SeparatorRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        $menuElementEntity = $this->factory->createMenuSeparator();

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->updateMenuSeparator($request->getMenuElementId(), $menuElementEntity);
    }

    private function updateMenuCatalogFilter(UpdateMenuElement_CatalogFilterRequest $request, MenuElementEntity $existMenuElementEntity): void
    {
        $catalogFilterEntity = $this->catalogFilterRepository->findById($request->filterId);

        $fileEntity = null;
        if ($request->image instanceof UploadedFile) {
            $fileGatewayRequest = new UploadedFileGatewaySaveRequest($request->image);
            $fileEntity = $this->fileGateway->saveMenuElementFile($fileGatewayRequest)->fileEntity;

            if (!is_null($fileEntity)) {
                $this->fileRepository->create($fileEntity);
            }
        }

        $menuElementEntity = $this->factory->createMenuCatalogFilter(filterEntity: $catalogFilterEntity, image: $fileEntity, menuName: $request->menuName);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->updateMenuCatalogFilter($request->getMenuElementId(), $menuElementEntity);
    }
}