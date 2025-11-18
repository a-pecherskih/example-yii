<?php

namespace app\apps\Application\UseCase\Menu\UpdateMenuElement;

use yii\web\UploadedFile;

class UpdateMenuElementRequest
{
    protected int $menuElementId;
    protected int $sort;
    public bool $isActive;
    protected ?UploadedFile $icon = null;
    public ?int $parentId = null;

    public function getMenuElementId(): int
    {
        return $this->menuElementId;
    }

    public function setMenuElementId(int $menuElementId): void
    {
        $this->menuElementId = $menuElementId;
    }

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

    public function getIcon(): ?UploadedFile
    {
        return $this->icon;
    }

    public function setIcon(?UploadedFile $icon): void
    {
        $this->icon = $icon;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function setParentId(?int $parentId): void
    {
        $this->parentId = $parentId;
    }
}