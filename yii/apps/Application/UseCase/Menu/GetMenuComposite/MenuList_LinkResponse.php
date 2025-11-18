<?php

namespace app\apps\Application\UseCase\Menu\GetMenuComposite;

class MenuList_LinkResponse extends MenuList_ElementResponse
{
    public function __construct(
        public int     $id,
        public string  $type,
        public string  $name,
        public ?string $url,
        public ?string  $icon_url,
        public ?string  $image_url
    )
    {
        parent::__construct($this->id, $this->type, $this->name, $this->icon_url, $this->image_url);
    }
}