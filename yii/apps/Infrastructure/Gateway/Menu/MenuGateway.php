<?php

namespace app\apps\Infrastructure\Gateway\Menu;

use app\apps\Application\Gateway\Menu\MenuGateway_CompositeResponse;
use app\apps\Application\Gateway\Menu\MenuGateway_LinkResponse;
use app\apps\Application\Gateway\Menu\MenuGateway_PopularBrandResponse;
use app\apps\Application\Gateway\Menu\MenuGatewayInterface;
use app\apps\Application\Gateway\Menu\MenuGatewayRequest;
use app\apps\Application\Gateway\Menu\MenuGatewayResponse;
use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayFullPathRequest;
use app\apps\Application\Gateway\UploadedFile\UploadedFileGatewayInterface;
use app\apps\Application\Gateway\Url\UrlGatewayInterface;
use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuPopularBrandEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\Menu\MenuSeparatorEntity;
use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\Property\PropertyListItemEntity;
use app\apps\Domain\Repository\BrandRepositoryInterface;
use app\apps\Domain\Repository\CatalogRepositoryInterface;
use app\apps\Domain\Repository\MenuPopularBrandRepositoryInterface;
use app\apps\Domain\Repository\PropertyRepositoryInterface;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;
use yii\db\Exception;

class MenuGateway implements MenuGatewayInterface
{
    public function __construct(
        private UrlGatewayInterface                 $urlGateway,
        private BrandRepositoryInterface            $brandRepository,
        private CatalogRepositoryInterface          $catalogRepository,
        private PropertyRepositoryInterface         $propertyRepository,
        private UploadedFileGatewayInterface        $fileGateway,
        private MenuPopularBrandRepositoryInterface $menuPopularBrandRepository
    )
    {
    }

    /**
     * @param MenuGatewayRequest $request
     * @return MenuGatewayResponse[]
     * @throws Exception
     */
    public function buildTree(MenuGatewayRequest $request): array
    {
        return $this->formMenuItem($request->menuElementsEntity);
    }

    /**
     * @param MenuElementEntity[] $menuElements
     * @return array
     * @throws Exception
     */
    private function formMenuItem(array $menuElements)
    {
        $result = [];

        foreach ($menuElements as $menuElement) {
            $response = match ($menuElement::class) {
                MenuLinkEntity::class => $this->formMenuLink($menuElement),
                MenuCategoryEntity::class => $this->formMenuCategory($menuElement),
                MenuPropertyListEntity::class => $this->formMenuPropertyList($menuElement),
                MenuPropertyListItemEntity::class => $this->formMenuPropertyListItem($menuElement),
                MenuBrandEntity::class => $this->formMenuBrand($menuElement),
                MenuBrandItemEntity::class => $this->formMenuBrandItem($menuElement),
                MenuCatalogFilterEntity::class => $this->formMenuCatalogFilter($menuElement),
                MenuGroupEntity::class => $this->formMenuGroup($menuElement),
                MenuSeparatorEntity::class => $this->formSeparator($menuElement),
                default => null
            };

            if (is_null($response)) continue;

            $response->setId($menuElement->getBaseElementId());
            $response->setMenuType($menuElement->getType());
            $response->setName(new StringValue($menuElement->getName()));

            if (!is_null($menuElement->getIcon())) {
                $iconUrl = $this->fileGateway->getRelativePathToFile(new UploadedFileGatewayFullPathRequest($menuElement->getIcon()))->fullpath;
                $response->setIconUrl(new UrlValue($iconUrl));
            }

            $result[] = $response;
        }

        return $result;
    }

    /**
     *
     */
    private function formMenuLink(MenuLinkEntity $menuElement): MenuGatewayResponse
    {
        return new MenuGateway_LinkResponse(
            url: $menuElement->getUrl()
        );
    }

    /**
     *
     */
    private function formMenuCategory(MenuCategoryEntity $menuElement): MenuGatewayResponse
    {
        $allName = $menuElement->getAllName() ? new StringValue($menuElement->getAllName()) : null;
        $children = $this->formMenuItem($menuElement->getChildren());

        $allUrl = $menuElement->getAllLink();
        if (is_null($allUrl)) {
            $allUrl = $this->urlGateway->getUrlByCategory($menuElement->getCategoryEntity())->getValue();
        }

        return new MenuGateway_CompositeResponse(children: $children, allName: $allName, allUrl: new UrlValue($allUrl));
    }

    /**
     *
     */
    private function formMenuPropertyList(MenuPropertyListEntity $menuElement): ?MenuGatewayResponse
    {
        $children = [];

        if ($menuElement->isUseAllItems()) {
            $listItemsIds = $this->catalogRepository->getAvailableListItemsIds($menuElement->getPropertyListEntity(), $menuElement->getCategoryEntity());
            $listItems = $this->propertyRepository->findListItemsByIds($listItemsIds, $menuElement->getPropertyListEntity());

            if (count($listItems) == 0) return null;

            /** @var PropertyListItemEntity $listItem */
            foreach ($listItems as $listItem) {
                $url = $this->urlGateway->getUrlByPropertyListItem($menuElement->getCategoryEntity(), $menuElement->getPropertyListEntity(), $listItem);

                $childResponse = new MenuGateway_LinkResponse(
                    url: $url,
                );
                $childResponse->setId($listItem->getId());
                $childResponse->setMenuType(MenuType::PropertyListItem);
                $childResponse->setName(new StringValue($listItem->getName()));

                $children[] = $childResponse;
            }
        } else {
            $children = $this->formMenuItem($menuElement->getChildren());

        }

        if (count($children) == 0) return null;

        return new MenuGateway_CompositeResponse(children: $children);
    }

    /**
     *
     */
    private function formMenuPropertyListItem(MenuPropertyListItemEntity $menuElement): MenuGatewayResponse
    {
        $url = $this->urlGateway->getUrlByPropertyListItem($menuElement->getCategoryEntity(), $menuElement->getPropertyListEntity(), $menuElement->getPropertyListItemEntity());
        $response = new MenuGateway_LinkResponse(
            url: $url,
        );

        if (!is_null($menuElement->getImage())) {
            $imageUrl = $this->fileGateway->getRelativePathToFile(new UploadedFileGatewayFullPathRequest($menuElement->getImage()))->fullpath;
            $response->setImageUrl(new UrlValue($imageUrl));
        }

        return $response;
    }

    /**
     *
     */
    private function formMenuBrand(MenuBrandEntity $menuElement): ?MenuGatewayResponse
    {
        $children = [];

        if ($menuElement->isUseAllBrands()) {
            $brandEntities = $this->brandRepository->getByCategory($menuElement->getCategoryEntity());

            if (count($brandEntities) == 0) return null;

            /** @var BrandEntity $brandEntity */
            foreach ($brandEntities as $brandEntity) {
                $url = $this->urlGateway->getUrlByBrand($menuElement->getCategoryEntity(), $brandEntity);

                $childResponse = new MenuGateway_LinkResponse(
                    url: $url,
                );

                $childResponse->setId($brandEntity->getId());
                $childResponse->setMenuType(MenuType::BrandItem);
                $childResponse->setName(new StringValue($brandEntity->getName()));

                $children[] = $childResponse;
            }
        } else {
            $children = $this->formMenuItem($menuElement->getChildren());
        }

        if (count($children) == 0) return null;

        return new MenuGateway_CompositeResponse(children: $children);
    }

    /**
     *
     */
    private function formMenuBrandItem(MenuBrandItemEntity $menuElement): MenuGatewayResponse
    {
        $url = $this->urlGateway->getUrlByBrand($menuElement->getCategoryEntity(), $menuElement->getBrandEntity());

        return new MenuGateway_LinkResponse(
            url: $url,
        );
    }

    /**
     *
     */
    private function formMenuCatalogFilter(MenuCatalogFilterEntity $menuElement): MenuGatewayResponse
    {
        $url = $this->urlGateway->getUrlByCatalogFilter($menuElement->getFilterEntity());

        $response = new MenuGateway_LinkResponse(
            url: $url,
        );


        if (!is_null($menuElement->getImage())) {
            $imageUrl = $this->fileGateway->getRelativePathToFile(new UploadedFileGatewayFullPathRequest($menuElement->getImage()))->fullpath;
            $response->setImageUrl(new UrlValue($imageUrl));
        }

        return $response;
    }

    /**
     *
     */
    private function formMenuGroup(MenuGroupEntity $menuElement): MenuGatewayResponse
    {
        $children = $this->formMenuItem($menuElement->getChildren());

        return new MenuGateway_CompositeResponse(children: $children);
    }

    /**
     *
     */
    private function formSeparator(MenuSeparatorEntity $menuElement): MenuGatewayResponse
    {
        return new MenuGatewayResponse();
    }

    /**
     * @return MenuGateway_PopularBrandResponse[]
     */
    public function getPopularBrands(): array
    {
        $popularBrands = $this->menuPopularBrandRepository->allActive();

        $result = [];

        /** @var MenuPopularBrandEntity $popularBrand */
        foreach ($popularBrands as $popularBrand) {
            $name = new StringValue($popularBrand->getName() ?? $popularBrand->getBrandEntity()->getName());
            $imageUrl = $this->fileGateway->getRelativePathToFile(new UploadedFileGatewayFullPathRequest($popularBrand->getImageEntity()))->fullpath;
            $url = $this->urlGateway->getUrlByBrand($popularBrand->getCategoryEntity(), $popularBrand->getBrandEntity());

            $result[] = new MenuGateway_PopularBrandResponse(
                name: $name,
                urlValue: $url,
                imageUrl: new UrlValue($imageUrl),
            );
        }

        return $result;
    }
}