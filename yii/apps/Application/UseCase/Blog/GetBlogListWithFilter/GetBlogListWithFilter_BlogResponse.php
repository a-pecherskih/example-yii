<?php

namespace app\apps\Application\UseCase\Blog\GetBlogListWithFilter;

class GetBlogListWithFilter_BlogResponse
{
    /**
     * @param string $name
     * @param string $slug
     * @param string $url
     * @param string $previewUrl
     * @param string $createdAt
     * @param GetBlogListWithFilter_CategoryResponse $category
     * @param GetBlogListWithFilter_CategoryResponse[] $categories
     * @param GetBlogListWithFilter_TagResponse[] $tags
     */
    public function __construct(
        public string $name,
        public string $slug,
        public string $url,
        public string $previewUrl,
        public string $createdAt,
        public GetBlogListWithFilter_CategoryResponse $category,
        public array $categories,
        public array $tags
    )
    {
    }
}