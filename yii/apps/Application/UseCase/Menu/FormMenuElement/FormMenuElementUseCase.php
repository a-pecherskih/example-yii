<?php

namespace app\apps\Application\UseCase\Menu\FormMenuElement;

use app\apps\Domain\Entity\Menu\MenuBrandEntity;
use app\apps\Domain\Entity\Menu\MenuBrandItemEntity;
use app\apps\Domain\Entity\Menu\MenuCatalogFilterEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\Entity\Menu\MenuGroupEntity;
use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListEntity;
use app\apps\Domain\Entity\Menu\MenuPropertyListItemEntity;
use app\apps\Domain\Entity\Menu\MenuSeparatorEntity;
use app\apps\Domain\Repository\BrandRepositoryInterface;
use app\apps\Domain\Repository\CatalogFilterRepositoryInterface;
use app\apps\Domain\Repository\CategoryRepositoryInterface;
use app\apps\Domain\Repository\MenuRepositoryInterface;
use app\apps\Domain\Repository\PropertyRepositoryInterface;
use yii\db\Exception;

class FormMenuElementUseCase
{
    public function __construct(
        private MenuRepositoryInterface          $menuRepository,
        private CategoryRepositoryInterface      $categoryRepository,
        private PropertyRepositoryInterface      $propertyRepository,
        private BrandRepositoryInterface         $brandRepository,
        private CatalogFilterRepositoryInterface $catalogFilterRepository,
    )
    {
    }

    public function __invoke(FormMenuElementRequest $request): FormMenuElementResponse
    {
        $response = null;
        $menuElementEntity = null;

        if ($request->menuElementId) {
            $menuElementEntity = $this->menuRepository->findMenuElementById($request->menuElementId);
        }

        if ($menuElementEntity instanceof MenuPropertyListEntity || $menuElementEntity instanceof MenuBrandEntity) {
            $menuElementEntity = $this->menuRepository->findMenuElementById($request->menuElementId, true);
        }

        if ($request instanceof FormMenuElement_CategoryRequest || $menuElementEntity instanceof MenuCategoryEntity) {
            $categoryEntities = $this->categoryRepository->all();
            $response = new FormMenuElement_CategoryResponse($categoryEntities);
        } elseif ($request instanceof FormMenuElement_PropertyListRequest || $menuElementEntity instanceof MenuPropertyListEntity || $menuElementEntity instanceof MenuPropertyListItemEntity) {
            $categoryEntities = $this->categoryRepository->all();
            $menuElementEntities = $this->menuRepository->getParentMenuElements();
            $propertyEntities = $this->propertyRepository->allWithValues(onlyList: true);
            $response = new FormMenuElement_PropertyListResponse($menuElementEntities, $categoryEntities, $propertyEntities);
        } elseif ($request instanceof FormMenuElement_BrandRequest || $menuElementEntity instanceof MenuBrandEntity || $menuElementEntity instanceof MenuBrandItemEntity) {
            $categoryEntities = $this->categoryRepository->all();
            $menuElementEntities = $this->menuRepository->getParentMenuElements();
            $brandEntities = $this->brandRepository->all();
            $response = new FormMenuElement_BrandResponse($menuElementEntities, $categoryEntities, $brandEntities);
        } elseif ($request instanceof FormMenuElement_LinkRequest || $menuElementEntity instanceof MenuLinkEntity || $menuElementEntity instanceof MenuGroupEntity) {
            $menuElementEntities = $this->menuRepository->getParentMenuElements();
            $response = new FormMenuElement_LinkResponse($menuElementEntities);
        } elseif ($request instanceof FormMenuElement_CatalogFilterRequest || $menuElementEntity instanceof MenuCatalogFilterEntity) {
            $menuElementEntities = $this->menuRepository->getParentMenuElements();
            $filterEntities = $this->catalogFilterRepository->all();
            $response = new FormMenuElement_CatalogFilterResponse($menuElementEntities, $filterEntities);
        } elseif ($menuElementEntity instanceof MenuSeparatorEntity) {
            $response = new FormMenuElementResponse();
        }

        if (is_null($response)) {
            throw new Exception('Not found menu type');
        }

        $response->setMenuElement($menuElementEntity);

        return $response;
    }
}