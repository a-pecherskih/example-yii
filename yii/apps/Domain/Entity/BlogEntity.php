<?php

namespace app\apps\Domain\Entity;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\Blog\BlogEventEntity;
use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\ValueObject\StringValue;

class BlogEntity
{
    private ?int $id = null;

    /**
     * @param BlogCategoryEntity[] $categories
     * @param BlogTagEntity[] $tags
     * @param FileEntity[] $gallery
     */
    public function __construct(
        private StringValue      $slug,
        private StringValue      $name,
        private string           $previewText,
        private string           $detailText,
        private bool             $isActive,
        private bool             $isArchive,
        private ?BlogEventEntity $blogEventEntity,
        private ?FileEntity      $previewPicture,
        private ?FileEntity      $detailPicture,
        private ?int              $sort,
        private array            $categories,
        private array            $tags,
        private array            $gallery,
        private ?\DateTime       $createdAt,
        private ?\DateTime       $updatedAt,
    )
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

    public function getPreviewText(): string
    {
        return $this->previewText;
    }

    public function getDetailText(): string
    {
        return $this->detailText;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function isArchive(): bool
    {
        return $this->isArchive;
    }


    public function getPreviewPicture(): ?FileEntity
    {
        return $this->previewPicture;
    }

    public function getDetailPicture(): ?FileEntity
    {
        return $this->detailPicture;
    }

    public function getSort(): ?int
    {
        return $this->sort;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    public function getBlogEventEntity(): ?BlogEventEntity
    {
        return $this->blogEventEntity;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function getGallery(): array
    {
        return $this->gallery;
    }
}