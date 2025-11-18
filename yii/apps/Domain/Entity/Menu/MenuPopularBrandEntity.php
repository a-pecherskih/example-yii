<?php

namespace app\apps\Domain\Entity\Menu;

use app\apps\Domain\Entity\BrandEntity;
use app\apps\Domain\Entity\CategoryEntity;
use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\ValueObject\StringValue;

class MenuPopularBrandEntity
{
    private ?int $id = null;

    public function __construct(
        private CategoryEntity $categoryEntity,
        private BrandEntity    $brandEntity,
        private bool           $isActive,
        private int            $sort,
        private FileEntity     $imageEntity,
        private ?StringValue   $name,
    )
    {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategoryEntity(): CategoryEntity
    {
        return $this->categoryEntity;
    }

    public function getBrandEntity(): BrandEntity
    {
        return $this->brandEntity;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function getName(): ?string
    {
        return $this->name?->getValue();
    }

    public function getImageEntity(): FileEntity
    {
        return $this->imageEntity;
    }

    public function getSort(): int
    {
        return $this->sort;
    }
}