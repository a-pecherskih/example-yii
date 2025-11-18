<?php

namespace app\apps\Domain\Entity;

use app\apps\Domain\ValueObject\MenuType;
use app\apps\Domain\ValueObject\StringValue;

abstract class MenuElementEntity
{
    protected ?int $id = null;
    protected ?int $baseElementId = null;
    protected ?int $parentElementId = null;

    private int $sort = 500;
    private bool $active = false;
    private ?FileEntity $icon = null;

    public function __construct(private StringValue $name)
    {
    }

    abstract function getType(): MenuType;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBaseElementId(): ?int
    {
        return $this->baseElementId;
    }

    public function setBaseElementId(?int $baseElementId): void
    {
        $this->baseElementId = $baseElementId;
    }

    public function getName(): string
    {
        return $this->name->getValue();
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
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function getParentElementId(): ?int
    {
        return $this->parentElementId;
    }

    public function setParentElementId(?int $parentElementId): void
    {
        $this->parentElementId = $parentElementId;
    }

    public function getIcon(): ?FileEntity
    {
        return $this->icon;
    }

    public function setIcon(?FileEntity $icon): void
    {
        $this->icon = $icon;
    }
}