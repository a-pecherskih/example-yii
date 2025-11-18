<?php

namespace app\apps\Infrastructure\Factory\Menu;

use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\Entity\Menu\MenuPopularBrandEntity;
use app\apps\Domain\Factory\MenuPopularBrandFactoryInterface;
use app\apps\Domain\ValueObject\StringValue;

class MenuPopularBrandFactory implements MenuPopularBrandFactoryInterface
{
    public function create(CategoryEntity $categoryEntity, BrandEntity $brandEntity, bool $isActive, int $sort, FileEntity $image, ?string $name = null): MenuPopularBrandEntity
    {
        if (!is_null($name)) {
            $name = new StringValue($name);
        }

        return new MenuPopularBrandEntity($categoryEntity, $brandEntity, $isActive, $sort, $image, $name);
    }
}