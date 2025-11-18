<?php

namespace app\apps\Application\UseCase\Blog\Blog\CreateBlog;

class CreateBlogRequest
{
    public function __construct(
        public string $slug,
        public string $name,
        public string $previewText,
        public string $detailText,
        public bool   $isActive,
        public bool   $isArchive,
        public bool   $isEvent,
        public ?string $eventFrom,
        public ?string $eventTo,
        public ?int   $sort,
        public string $createdAt,
        public array  $categoryIds,
        public array  $tagIds,
    )
    {
    }
}