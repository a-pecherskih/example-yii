<?php

namespace app\apps\Application\UseCase\Blog\Blog\ImportBlog;

class ImportBlogRequest
{
    public function __construct(
        public string $slug,
        public string $name,
        public string $previewText,
        public string $detailText,
        public bool   $isActive,
        public bool   $isArchive,
        public bool   $isEvent,
        public string $eventFrom,
        public string $eventTo,
        public int    $previewPicture,
        public ?int   $detailPicture,
        public ?int    $sort,
        public string $createdAt,
        public string $updatedAt,
        public array  $galleryIds,
        public array  $categoryIds,
        public array  $tagIds,
        public int    $id
    )
    {
    }
}