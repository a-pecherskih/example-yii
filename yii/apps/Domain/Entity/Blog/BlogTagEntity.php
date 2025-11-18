<?php

namespace app\apps\Domain\Entity\Blog;

use app\apps\Domain\ValueObject\StringValue;

class BlogTagEntity
{
    private ?int $id = null;

    public function __construct(private StringValue $slug, private StringValue $name)
    {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSlug(): string
    {
        return $this->slug->getValue();
    }

    public function getName(): string
    {
        return $this->name->getValue();
    }
}