<?php

namespace app\apps\Infrastructure\Factory;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\Blog\BlogEventEntity;
use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\Entity\BlogEntity;
use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\Factory\BlogFactoryInterface;
use app\apps\Domain\ValueObject\StringValue;

class BlogFactory implements BlogFactoryInterface
{

    public function createCategory(string $slug, string $name, bool $isActive): BlogCategoryEntity
    {
        return new BlogCategoryEntity(new StringValue($slug), new StringValue($name), $isActive);
    }

    public function createTag(string $slug, string $name): BlogTagEntity
    {
        return new BlogTagEntity(new StringValue($slug), new StringValue($name));
    }

    public function create(string           $slug,
                           string           $name,
                           string           $previewText,
                           string           $detailText,
                           bool             $isActive,
                           bool             $isArchive,
                           ?BlogEventEntity $blogEventEntity,
                           ?FileEntity       $previewPicture,
                           ?FileEntity      $detailPicture,
                           ?int              $sort,
                           array            $categories,
                           array            $tags,
                           array            $gallery,
                           ?string          $createdAt = null,
                           ?string          $updatedAt = null,
    ): BlogEntity
    {
        if (!is_null($createdAt)) {
            $createdAt = new \DateTime($createdAt);
        }
        if (!is_null($updatedAt)) {
            $updatedAt = new \DateTime($updatedAt);
        }

        return new BlogEntity(
            slug: new StringValue($slug),
            name: new StringValue($name),
            previewText: $previewText,
            detailText: $detailText,
            isActive: $isActive,
            isArchive: $isArchive,
            blogEventEntity: $blogEventEntity,
            previewPicture: $previewPicture,
            detailPicture: $detailPicture,
            sort: $sort,
            categories: $categories,
            tags: $tags,
            gallery: $gallery,
            createdAt: $createdAt,
            updatedAt: $updatedAt
        );
    }

    public function createEvent(string $from, string $to): BlogEventEntity
    {
        return new BlogEventEntity(new \DateTime($from), new \DateTime($to));
    }
}