<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\Menu\MenuCategoryEntity;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class MenuCategoryTypeFactory extends MenuTypeFactory
{
    public function __construct(private CategoryEntity $categoryEntity, private ?string $allName, private ?string $allLink)
    {
        //
    }

    public function getMenuElement(): MenuCategoryEntity
    {
        $allLink = empty($this->allLink) ? null : new UrlValue($this->allLink);
        $allName = empty($this->allName) ? $this->categoryEntity->getName() : $this->allName;

        return new MenuCategoryEntity($this->categoryEntity, new StringValue($allName), $allLink);
    }
}