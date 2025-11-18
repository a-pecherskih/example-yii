<?php

namespace app\apps\Application\Gateway\Menu;

use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class MenuGatewayResponse
{
    private int $id;
    private MenuType $menuType;
    private StringValue $name;
    private ?UrlValue $imageUrl = null;
    private ?UrlValue $iconUrl = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getMenuType(): MenuType
    {
        return $this->menuType;
    }

    public function setMenuType(MenuType $menuType): void
    {
        $this->menuType = $menuType;
    }

    public function getName(): StringValue
    {
        return $this->name;
    }

    public function setName(StringValue $name): void
    {
        $this->name = $name;
    }

    public function getImageUrl(): ?UrlValue
    {
        return $this->imageUrl;
    }

    public function setImageUrl(?UrlValue $imageUrl): void
    {
        $this->imageUrl = $imageUrl;
    }

    public function getIconUrl(): ?UrlValue
    {
        return $this->iconUrl;
    }

    public function setIconUrl(?UrlValue $iconUrl): void
    {
        $this->iconUrl = $iconUrl;
    }
}