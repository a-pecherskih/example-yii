<?php

namespace app\apps\Domain\Factory;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\Blog\BlogEventEntity;
use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\Entity\BlogEntity;
use app\apps\Domain\Entity\FileEntity;

interface BlogFactoryInterface
{
    public function createCategory(string $slug, string $name, bool $isActive): BlogCategoryEntity;

    public function createTag(string $slug, string $name): BlogTagEntity;

    public function createEvent(string $from, string $to): BlogEventEntity;

    /**
     * @param BlogCategoryEntity[] $categories
     * @param BlogTagEntity[] $tags
     * @param FileEntity[] $gallery
     */
    public function create(string           $slug,
                           string           $name,
                           string           $previewText,
                           string           $detailText,
                           bool             $isActive,
                           bool             $isArchive,
                           ?BlogEventEntity $blogEventEntity,
                           FileEntity       $previewPicture,
                           ?FileEntity      $detailPicture,
                           int              $sort,
                           array            $categories,
                           array            $tags,
                           array            $gallery,
                           ?string          $createdAt = null,
                           ?string          $updatedAt = null,
    ): BlogEntity;
}