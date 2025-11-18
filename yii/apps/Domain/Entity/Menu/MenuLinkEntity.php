<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\MenuElementEntity;
use app\apps\Domain\Entity\UrlEntity;
use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class MenuLinkEntity extends MenuElementEntity
{
    public function __construct(private StringValue $name, private UrlValue $urlValue)
    {
        parent::__construct($name);
    }

    public function getUrl(): UrlValue
    {
        return $this->urlValue;
    }

    function getType(): MenuType
    {
        return MenuType::Link;
    }
}