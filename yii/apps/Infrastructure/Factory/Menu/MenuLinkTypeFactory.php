<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\Menu\MenuLinkEntity;
use app\apps\Domain\Entity\UrlEntity;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class MenuLinkTypeFactory extends MenuTypeFactory
{
    public function __construct(private string $name, private UrlValue $urlValue)
    {
    }

    public function getMenuElement(): MenuLinkEntity
    {
        return new MenuLinkEntity(new StringValue($this->name), $this->urlValue);
    }
}