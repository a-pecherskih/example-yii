<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayInterface;
use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewaySaveRequest;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Factory\MenuFactoryInterface;
use app\apps\Domain\Repository\BrandRepositoryInterface;
use app\apps\Domain\Repository\CatalogFilterRepositoryInterface;
use app\apps\Domain\Repository\CategoryRepositoryInterface;
use app\apps\Domain\Repository\MenuRepositoryInterface;
use app\apps\Domain\Repository\PropertyRepositoryInterface;
use yii\db\Exception;
use yii\web\UploadedFile;

class CreateMenuElementUseCase
{
    public function __construct(
        private MenuFactoryInterface             $factory,
        private MenuRepositoryInterface          $repository,
        private CategoryRepositoryInterface      $categoryRepository,
        private PropertyRepositoryInterface      $propertyRepository,
        private BrandRepositoryInterface         $brandRepository,
        private CatalogFilterRepositoryInterface $catalogFilterRepository,
        private UploadedFileGatewayInterface     $fileGateway
    )
    {
    }

    public function __invoke(CreateMenuElementRequest $request): CreateMenuElementResponse
    {
        /** @var ?MenuElementEntity $menuElementEntity */
        $parentElementEntity = null;

        if (!is_null($request->getParentId())) {
            $parentElementEntity = $this->repository->findMenuElementById($request->getParentId());
        }

        return match ($request::class) {
            CreateMenuElement_CategoryRequest::class => $this->createMenuCategory($request),
            CreateMenuElement_PropertyRequest::class => $this->createMenuPropertyList($request, $parentElementEntity),
            CreateMenuElement_PropertyListItemRequest::class => $this->createMenuPropertyListItem($request, $parentElementEntity),
            CreateMenuElement_BrandRequest::class => $this->createMenuBrand($request, $parentElementEntity),
            CreateMenuElement_BrandItemRequest::class => $this->createMenuBrandItem($request, $parentElementEntity),
            CreateMenuElement_LinkRequest::class => $this->createMenuLink($request, $parentElementEntity),
            CreateMenuElement_GroupRequest::class => $this->createMenuGroup($request, $parentElementEntity),
            CreateMenuElement_CatalogFilterRequest::class => $this->createMenuCatalogFilter($request, $parentElementEntity),
            CreateMenuElement_SeparatorRequest::class => $this->createMenuSeparator($request),
            default => throw new Exception('Menu type not found')
        };
    }

    private function fillCommonFields(CreateMenuElementRequest $request, MenuElementEntity $menuElementEntity): void
    {
        // Общие поля
        $menuElementEntity->setSort($request->getSort());
        $menuElementEntity->setActive($request->isActive());

        if ($request->getIcon() instanceof UploadedFile) {
            $fileGatewayRequest = new UploadedFileGatewaySaveRequest($request->getIcon());
            $fileEntity = $this->fileGateway->saveMenuElementFile($fileGatewayRequest)->fileEntity;
            $menuElementEntity->setIcon($fileEntity);
        }
    }

    /**
     *
     */
    private function createMenuCategory(CreateMenuElement_CategoryRequest $request): CreateMenuElementResponse
    {
        $categoryEntity = $this->categoryRepository->findById($request->categoryId);
        /** @var MenuCategoryEntity $menuElementEntity */
        $menuElementEntity = $this->factory->createMenuCategory($categoryEntity, $request->allName, $request->link);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuCategory($menuElementEntity);
        return new CreateMenuElementResponse($menuElementEntity);
    }

    /**
     *
     */
    private function createMenuPropertyList(CreateMenuElement_PropertyRequest $request, MenuElementEntity $parentElementEntity): CreateMenuElementResponse
    {
        $listItems = [];
        $categoryEntity = $this->categoryRepository->findById($request->categoryId);

        if (!$request->useAllItems && count($request->listItemIds)) {
            /** @var PropertyListEntity $propertyListEntity */
            $propertyListEntity = $this->propertyRepository->findById($request->propertyId, $request->listItemIds);

            foreach ($propertyListEntity->getAvailableValues() as $propertyListItemEntity) {
                $listItems[] = $this->factory->createMenuPropertyListItem($parentElementEntity->getCategoryEntity(), $propertyListEntity, $propertyListItemEntity);
            }
        } else {
            /** @var PropertyListEntity $propertyListEntity */
            $propertyListEntity = $this->propertyRepository->findById($request->propertyId);
        }

        $menuElementEntity = $this->factory->createMenuPropertyList($categoryEntity, $propertyListEntity, $request->useAllItems);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuPropertyList($parentElementEntity, $menuElementEntity);

        if (count($listItems) > 0) {
            foreach ($listItems as $listItemEntity) {
                $this->repository->createMenuPropertyListItem($menuElementEntity, $listItemEntity);
            }
        }

        return new CreateMenuElementResponse($menuElementEntity);
    }

    /**
     *
     */
    private function createMenuPropertyListItem(CreateMenuElement_PropertyListItemRequest $request, MenuElementEntity $parentElementEntity): CreateMenuElementResponse
    {
        $categoryEntity = $this->categoryRepository->findById($request->categoryId);
        /** @var PropertyListEntity $propertyListEntity */
        $propertyListEntity = $this->propertyRepository->findById($request->propertyId, (array)$request->propertyListItemId);
        $fileEntity = null;

        if ($request->image instanceof UploadedFile) {
            $fileGatewayRequest = new UploadedFileGatewaySaveRequest($request->image);
            $fileEntity = $this->fileGateway->saveMenuElementFile($fileGatewayRequest)->fileEntity;
        }

        $menuElementEntity = $this->factory->createMenuPropertyListItem(
            categoryEntity: $categoryEntity,
            propertyListEntity: $propertyListEntity,
            propertyListItemEntity: $propertyListEntity->getAvailableValues()[0],
            image: $fileEntity
        );

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuPropertyListItem($parentElementEntity, $menuElementEntity);
        return new CreateMenuElementResponse($menuElementEntity);
    }

    /**
     *
     */
    private function createMenuBrand(CreateMenuElement_BrandRequest $request, MenuElementEntity $parentElementEntity): CreateMenuElementResponse
    {
        $listItems = [];
        $categoryEntity = $this->categoryRepository->findById($request->categoryId);

        if (!$request->useAllItems && count($request->brandItemIds)) {
            $brandEntities = $this->brandRepository->findByIds($request->brandItemIds);

            foreach ($brandEntities as $brandEntity) {
                $listItems[] = $this->factory->createMenuBrandItem($categoryEntity, $brandEntity);
            }
        }

        /** @var MenuBrandEntity $menuElementEntity */
        $menuElementEntity = $this->factory->createMenuBrand($categoryEntity, $request->useAllItems);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuBrand($parentElementEntity, $menuElementEntity);

        if (count($listItems) > 0) {
            foreach ($listItems as $listItemEntity) {
                $this->repository->createMenuBrandItem($menuElementEntity, $listItemEntity);
            }
        }

        return new CreateMenuElementResponse($menuElementEntity);
    }

    /**
     *
     */
    private function createMenuBrandItem(CreateMenuElement_BrandItemRequest $request, MenuElementEntity $parentElementEntity): CreateMenuElementResponse
    {
        $categoryEntity = $this->categoryRepository->findById($request->categoryId);
        $brandEntity = $this->brandRepository->findById($request->brandItemId);

        $menuElementEntity = $this->factory->createMenuBrandItem($categoryEntity, $brandEntity);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuBrandItem($parentElementEntity, $menuElementEntity);
        return new CreateMenuElementResponse($menuElementEntity);
    }

    /**
     *
     */
    private function createMenuLink(CreateMenuElement_LinkRequest $request, ?MenuElementEntity $parentElementEntity): CreateMenuElementResponse
    {
        $menuElementEntity = $this->factory->createMenuLink(name: $request->name, url: $request->link);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuLink($parentElementEntity, $menuElementEntity);

        return new CreateMenuElementResponse($menuElementEntity);
    }

    /**
     *
     */
    private function createMenuGroup(CreateMenuElement_GroupRequest $request, ?MenuElementEntity $parentElementEntity): CreateMenuElementResponse
    {
        $menuElementEntity = $this->factory->createMenuGroup(name: $request->name);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuGroup($parentElementEntity, $menuElementEntity);

        return new CreateMenuElementResponse($menuElementEntity);
    }

    /**
     *
     */
    private function createMenuCatalogFilter(CreateMenuElement_CatalogFilterRequest $request, MenuElementEntity $parentElementEntity): CreateMenuElementResponse
    {
        $catalogFilterEntity = $this->catalogFilterRepository->findById($request->filterId);
        $fileEntity = null;

        if ($request->image instanceof UploadedFile) {
            $fileGatewayRequest = new UploadedFileGatewaySaveRequest($request->image);
            $fileEntity = $this->fileGateway->saveMenuElementFile($fileGatewayRequest)->fileEntity;
        }

        $menuElementEntity = $this->factory->createMenuCatalogFilter(filterEntity: $catalogFilterEntity, image: $fileEntity, menuName: $request->name);

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuCatalogFilter($parentElementEntity, $menuElementEntity);

        return new CreateMenuElementResponse($menuElementEntity);
    }

    /**
     *
     */
    private function createMenuSeparator(CreateMenuElement_SeparatorRequest $request): CreateMenuElementResponse
    {
        $menuElementEntity = $this->factory->createMenuSeparator();

        $this->fillCommonFields($request, $menuElementEntity);

        $this->repository->createMenuSeparator($menuElementEntity);

        return new CreateMenuElementResponse($menuElementEntity);
    }
}