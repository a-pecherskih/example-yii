<?php

namespace app\apps\Infrastructure\Seeder;

use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_BrandRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_CategoryRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_CategoryResponse;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_PropertyListItemRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_PropertyListItemResponse;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_PropertyRequest;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElement_PropertyResponse;
use app\apps\Application\UseCase\Menu\CreateMenuElement\CreateMenuElementUseCase;
use app\apps\Domain\Entity\Filter\CatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuMainEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\Property\PropertyListEntity;
use app\apps\Domain\Entity\Property\PropertyListItemEntity;
use app\apps\Domain\Factory\FilterFactoryInterface;
use app\apps\Domain\Factory\UrlFactoryInterface;
use app\apps\Domain\Repository\CatalogRepositoryInterface;
use app\apps\Domain\Repository\CategoryRepositoryInterface;
use app\apps\Domain\Repository\CatalogFilterRepositoryInterface;
use app\apps\Domain\Repository\PropertyRepositoryInterface;
use app\apps\Domain\Repository\UrlRepositoryInterface;
use app\apps\Domain\Seeder\MenuSeederInterface;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;
use app\apps\Infrastructure\Database\Models\Menu\MenuElementRecord;

class CommonMenuSeeder implements MenuSeederInterface
{
    public function __construct(
        private CreateMenuElementUseCase         $createMenuElementUseCase,
        private CategoryRepositoryInterface      $categoryRepository,
        private UrlFactoryInterface              $urlFactory,
        private UrlRepositoryInterface           $urlRepository,
        private PropertyRepositoryInterface      $propertyRepository,
        private FilterFactoryInterface           $filterFactory,
        private CatalogFilterRepositoryInterface $filterRepository,
        private CatalogRepositoryInterface       $catalogRepository,
    )
    {
    }

    public function seed()
    {
        MenuElementRecord::deleteAll();

        $this->createOboi();
    }

    public function createOboi(): void
    {
        $categoryMenuElement = $this->seedMenuCategory('oboi', 'Все обои', null, 1, true);

        $menuPropertyListEntity_Type = $this->seedMenuPropertyList($categoryMenuElement, 'type', true, 1, true);

        $menuPropertyListEntity_Material = $this->seedMenuPropertyList($categoryMenuElement, 'material', false, 2, true);

        $propertiesMaterialItems = [
            'bumazhnye' => [
                'sort' => 1,
                'is_active' => true
            ],
            'plastik' => [
                'sort' => 2,
                'is_active' => true
            ],
            'vinilovye' => [
                'sort' => 3,
                'is_active' => true
            ],
        ];
        $this->seedMenuPropertyListItems($menuPropertyListEntity_Material, $propertiesMaterialItems);

        $menuPropertyListEntity_Material = $this->seedMenuBrand($categoryMenuElement, 'material', false, 2, true);
    }

    private function seedMenuMain(string $name, string $code): MenuMainEntity
    {
        $menuMainEntity = $this->factory->createMenuMain($name, $code);
        $this->repository->createMenuMain($menuMainEntity);

        return $menuMainEntity;
    }

    private function seedMenuCategory(string $categorySlug, ?string $allName, ?string $link, int $sort, bool $isActive): MenuCategoryEntity
    {
        $categoryEntity = $this->categoryRepository->findBySlug($categorySlug);

        $request = new CreateMenuElement_CategoryRequest(
            categoryId: $categoryEntity->getId(),
            allName: $allName,
            link: $link,
            sort: $sort,
            isActive: $isActive
        );

        /** @var CreateMenuElement_CategoryResponse $response */
        $response = ($this->createMenuElementUseCase)($request);

        return $response->menuCategoryEntity;
    }

    private function seedMenuPropertyList(MenuCategoryEntity $parent, string $propertySlug, bool $useAllItems, int $sort, bool $isActive): MenuPropertyListEntity
    {
        /** @var PropertyListEntity $propertyListEntity */
        $propertyListEntity = $this->propertyRepository->findBySlug($propertySlug);

        $request = new CreateMenuElement_PropertyRequest(
            parentId: $parent->getBaseElementId(),
            categoryId: $parent->getCategoryEntity()->getId(),
            propertyId: $propertyListEntity->getId(),
            useAllItems: $useAllItems,
            sort: $sort,
            isActive: $isActive,
            listItemIds: []
        );

        /** @var CreateMenuElement_PropertyResponse $response */
        $response = ($this->createMenuElementUseCase)($request);

        return $response->menuPropertyListEntity;

    }

    public function seedMenuPropertyListItems(MenuPropertyListEntity $parent, array $items): void
    {
        /** @var PropertyListEntity $propertyListEntity */
        $propertyListItemEntities = $this->propertyRepository->findListItemsBySlugs(array_keys($items), $parent->getPropertyListEntity());

        /** @var PropertyListItemEntity $propertyListItemEntity */
        foreach ($propertyListItemEntities as $propertyListItemEntity) {
            $request = new CreateMenuElement_PropertyListItemRequest(
                parentId: $parent->getBaseElementId(),
                categoryId: $parent->getCategoryEntity()->getId(),
                propertyId: $parent->getPropertyListEntity()->getId(),
                listItemId: $propertyListItemEntity->getId(),
                sort: $items[$propertyListItemEntity->getSlug()]['sort'],
                isActive: $items[$propertyListItemEntity->getSlug()]['is_active'],
                image: null
            );

            /** @var CreateMenuElement_PropertyListItemResponse $response */
            $response = ($this->createMenuElementUseCase)($request);
        }
    }

    /**
     * @param MenuElementEntity $parent
     * @param bool $useAllItems
     * @param int $sort
     * @param bool $isActive
     * @return MenuBrandEntity
     * @throws \Exception
     */
    private function seedMenuBrand(MenuElementEntity $parent, bool $useAllItems, int $sort, bool $isActive): MenuBrandEntity
    {
//        $request = new CreateMenuElement_BrandRequest(
//            parentId: $parent->getBaseElementId(),
//            propertyId: $propertyListEntity->getId(),
//            useAllItems: $useAllItems,
//            sort: $sort,
//            isActive: $isActive
//        );
//
//        /** @var CreateMenuElement_PropertyResponse $response */
//        $response = ($this->createMenuElementUseCase)($request);
//
//        return $response->menuPropertyListEntity;
    }

    private function seedMenuGroup(MenuElementEntity $parent, string $name): MenuGroupEntity
    {
        $menuGroupEntity = $this->factory->createMenuGroup($name);
        $this->repository->createMenuGroup($parent, $menuGroupEntity);

        return $menuGroupEntity;
    }

    private function seedMenuLink(MenuElementEntity $parent, string $name, UrlValue $urlValue): MenuLinkEntity
    {
        $urlEntity = $this->urlRepository->findByUrl($urlValue);

        if (is_null($urlEntity)) {
            $urlEntity = $this->urlFactory->create($urlValue->getValue());
            $this->urlRepository->create($urlEntity);
        }

        $menuLinkEntity = $this->factory->createMenuLink($name, $urlEntity);
        $this->repository->createMenuLink($parent, $menuLinkEntity);

        return $menuLinkEntity;
    }
}