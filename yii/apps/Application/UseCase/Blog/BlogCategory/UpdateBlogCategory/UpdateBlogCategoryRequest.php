<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\UpdateBlogCategory;

class UpdateBlogCategoryRequest
{
    public function __construct(
        public int    $id,
        public string $name,
        public string $slug,
        public bool   $isActive,
    )
    {
    }
}