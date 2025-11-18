<?php

namespace app\apps\Application\UseCase\Menu\GetMenuComposite;

class MenuListResponse
{
    /**
     * @param MenuList_ElementResponse[] $tree
     * @param MenuList_PopularBrandResponse[] $popualr_brands
     */
    public function __construct(
        public array $tree,
        public array $popualr_brands,
    )
    {
    }
}