<?php

namespace app\apps\Application\UseCase\Menu\CreateMenuElement;

use yii\web\UploadedFile;

abstract class CreateMenuElementRequest
{
    protected int $sort;
    protected bool $isActive;
    protected ?UploadedFile $icon = null;
    protected ?int $parentId = null;

    public function getSort(): int
    {
        return $this->sort;
    }

    public function setSort(int $sort): void
    {
        $this->sort = $sort;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): void
    {
        $this->isActive = $isActive;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function setParentId(?int $parentId): void
    {
        $this->parentId = $parentId;
    }

    public function getIcon(): ?UploadedFile
    {
        return $this->icon;
    }

    public function setIcon(?UploadedFile $icon): void
    {
        $this->icon = $icon;
    }
}