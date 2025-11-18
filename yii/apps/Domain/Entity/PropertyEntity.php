<?php

namespace app\apps\Domain\Entity;

use app\apps\Domain\ValueObject\PropertyType;
use app\apps\Domain\ValueObject\StringValue;

abstract class PropertyEntity
{
    protected ?int $id = null;
    /**
     * Значение конкретного товара
     * @var mixed|null
     */
    protected mixed $productValue = null;
    protected int $sort = 500;
    protected bool $notDisabled = false;
    /**
     * Очередность применения фильтра пользователем
     * @var int|null
     */
    protected ?int $orderNumberInApply = null;

    public function __construct(
        protected StringValue $name,
        protected StringValue $slug,
    )
    {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name->getValue();
    }

    public function getSlug(): string
    {
        return $this->slug->getValue();
    }

    public function setSort(?int $sort): void
    {
        if (is_null($sort)) return;

        $this->sort = $sort;
    }

    public function getSort(): int
    {
        return $this->sort;
    }

    abstract function getType(): PropertyType;

    abstract function setProductValue(mixed $value): void;

    abstract function getProductValueText(): ?string;

    function getProductValue(): mixed
    {
        return $this->productValue;
    }

    public function isNotDisabled(): bool
    {
        return $this->notDisabled;
    }

    public function setNotDisabled(bool $notDisabled): void
    {
        $this->notDisabled = $notDisabled;
    }

    public function getOrderNumberInApply(): ?int
    {
        return $this->orderNumberInApply;
    }

    public function setOrderNumberInApply(?int $orderNumberInApply): void
    {
        $this->orderNumberInApply = $orderNumberInApply;
    }
}