<?php

namespace app\apps\Application\UseCase\Blog\GetBlogListWithFilter;

class GetBlogListWithFilterRequest
{
    public function __construct(
        public int $page,
        public int $perPage,
        public ?string $sort,
        public ?string $categorySlug,
        public ?string $tagSlug,

    )
    {
    }
}