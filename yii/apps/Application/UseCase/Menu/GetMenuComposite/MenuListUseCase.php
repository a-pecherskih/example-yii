<?php

namespace app\apps\Application\UseCase\Menu\GetMenuComposite;

use app\apps\Application\Gateway\Menu\MenuGateway_CompositeResponse;
use app\apps\Application\Gateway\Menu\MenuGateway_LinkResponse;
use app\apps\Application\Gateway\Menu\MenuGateway_PopularBrandResponse;
use app\apps\Application\Gateway\Menu\MenuGatewayInterface;
use app\apps\Application\Gateway\Menu\MenuGatewayRequest;
use app\apps\Application\Gateway\Menu\MenuGatewayResponse;
use app\apps\Domain\Repository\MenuRepositoryInterface;
use yii\db\Exception;

class MenuListUseCase
{
    public function __construct(
        private MenuRepositoryInterface $repository,
        private MenuGatewayInterface    $menuGateway
    )
    {
    }

    /**
     * @throws Exception
     */
    public function __invoke()
    {
        return $this->getMenu();
//        return \Yii::$app->cache->getOrSet('menu', function () {
//            return $this->getMenu();
//        }, 60 * 60 * 24);
    }

    private function getMenu(): MenuListResponse
    {
        $menuElementsEntity = $this->repository->getTreeMenuElements();

        $menuGatewayResponses = $this->menuGateway->buildTree(new MenuGatewayRequest($menuElementsEntity));
        $menuPopularResponses = $this->menuGateway->getPopularBrands();

        $treeResponse = $this->treeResponse($menuGatewayResponses);
        $brandResponses = $this->formPopularBrands($menuPopularResponses);

        return new MenuListResponse($treeResponse, $brandResponses);
    }

    /**
     * @param MenuGateway_PopularBrandResponse[] $popularBrandsResponses
     * @return MenuList_PopularBrandResponse[]
     */
    private function formPopularBrands(array $popularBrandsResponses)
    {
        $result = [];

        foreach ($popularBrandsResponses as $popularBrandResponse) {
            $result[] = new MenuList_PopularBrandResponse(name: $popularBrandResponse->name->getValue(), image_url: $popularBrandResponse->imageUrl->getValue(), url: $popularBrandResponse->urlValue->getValue());
        }

        return $result;
    }

    /**
     * @param MenuGatewayResponse[] $menuGatewayResponses
     * @return MenuList_ElementResponse[]
     * @throws Exception
     */
    private function treeResponse(array $menuGatewayResponses): array
    {
        $result = [];

        foreach ($menuGatewayResponses as $menuGatewayResponse) {
            $children = null;
            $response = null;

            if ($menuGatewayResponse instanceof MenuGateway_LinkResponse) {
                $response = new MenuList_LinkResponse(
                    id: $menuGatewayResponse->getId(),
                    type: $menuGatewayResponse->getMenuType()->name,
                    name: $menuGatewayResponse->getName()->getValue(),
                    url: $menuGatewayResponse->url?->getValue(),
                    icon_url: $menuGatewayResponse->getIconUrl()?->getValue(),
                    image_url: $menuGatewayResponse->getImageUrl()?->getValue(),
                );
            } elseif ($menuGatewayResponse instanceof MenuGateway_CompositeResponse) {
                $children = [];

                if (count($menuGatewayResponse->children)) {
                    $children = $this->treeResponse($menuGatewayResponse->children);
                }

                $response = new MenuList_CompositeResponse(
                    id: $menuGatewayResponse->getId(),
                    type: $menuGatewayResponse->getMenuType()->name,
                    name: $menuGatewayResponse->getName()->getValue(),
                    allName: $menuGatewayResponse->getName()?->getValue(),
                    url: $menuGatewayResponse->allUrl?->getValue(),
                    children: $children,
                    icon_url: $menuGatewayResponse->getIconUrl()?->getValue(),
                    image_url: $menuGatewayResponse->getImageUrl()?->getValue(),
                );
            } elseif ($menuGatewayResponse instanceof MenuGatewayResponse) {
                $response = new MenuList_LinkResponse(
                    id: $menuGatewayResponse->getId(),
                    type: $menuGatewayResponse->getMenuType()->name,
                    name: $menuGatewayResponse->getName()->getValue(),
                    url: null,
                    icon_url: null,
                    image_url: null,
                );
            }

            $result[] = $response;
        }

        return $result;
    }
}