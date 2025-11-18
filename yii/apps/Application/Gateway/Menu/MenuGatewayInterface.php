<?php

namespace app\apps\Application\Gateway\Menu;

interface MenuGatewayInterface
{
    /**
     * @param MenuGatewayRequest $request
     * @return MenuGatewayResponse[]
     */
    public function buildTree(MenuGatewayRequest $request): array;
    public function getPopularBrands(): array;
}