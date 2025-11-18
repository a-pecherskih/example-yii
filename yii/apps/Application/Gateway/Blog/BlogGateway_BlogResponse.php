<?php

namespace app\apps\Application\Gateway\Blog;

use app\apps\Domain\ValueObject\StringValue;
use app\apps\Domain\ValueObject\UrlValue;

class BlogGateway_BlogResponse
{
    /**
     * @param StringValue $name
     * @param UrlValue|null $previewUrl
     * @param StringValue $createdAt
     * @param BlogGateway_CategoryResponse[] $categories
     * @param BlogGateway_TagResponse[] $tags
     */
    public function __construct(
        public StringValue $name,
        public StringValue $slug,
        public UrlValue $url,
        public ?UrlValue $previewUrl,
        public StringValue $createdAt,
        public array $categories,
        public array $tags
    )
    {
    }
}