<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\CreateBlogCategory;

class CreateBlogCategoryRequest
{
    public function __construct(
        public string $name,
        public string $slug,
        public bool   $isActive,
        public ?int   $oldId = null,
    )
    {
    }
}