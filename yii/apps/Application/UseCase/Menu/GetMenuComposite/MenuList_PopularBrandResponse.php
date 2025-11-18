<?php

namespace app\apps\Application\UseCase\Menu\GetMenuComposite;

class MenuList_PopularBrandResponse
{
    public function __construct(
        public string  $name,
        public string  $url,
        public ?string $image_url
    )
    {
    }
}