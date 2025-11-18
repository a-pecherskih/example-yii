<?php

namespace app\apps\Application\UseCase\Menu\GetMenuComposite;

class MenuList_ElementResponse
{
    public function __construct(
        public int     $id,
        public string  $type,
        public string  $name,
        public ?string $icon_url,
        public ?string $image_url
    )
    {
    }
}