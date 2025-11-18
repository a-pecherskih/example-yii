<?php

namespace app\apps\Application\Gateway\Blog;

class BlogGatewayResponse
{
    /**
     * @param BlogGateway_CategoryResponse[] $categories
     * @param BlogGateway_TagResponse[] $tags
     * @param BlogGateway_BlogResponse[] $blogs
     * @param BlogGateway_SortResponse[] $sorts
     * @param BlogGateway_ShowByResponse[] $showBy
     */
    public function __construct(public array $categories, public array $tags, public array $blogs, public array $sorts, public array $showBy)
    {
    }
}