<?php

namespace app\apps\Application\UseCase\Blog\GetBlogListWithFilter;

class GetBlogListWithFilterResponse
{
    /**
     * @param GetBlogListWithFilter_CategoryResponse[] $categories
     * @param GetBlogListWithFilter_TagResponse[] $tags
     * @param GetBlogListWithFilter_BlogResponse[] $blogs
     * @param GetBlogListWithFilter_PaginationResponse $pagination
     * @param GetBlogListWithFilter_SortResponse[] $sorts
     * @param GetBlogListWithFilter_ShowByResponse[] $showBy
     */
    public function __construct(public array $categories, public array $tags, public array $blogs, public GetBlogListWithFilter_PaginationResponse $pagination, public array $sorts, public array $showBy)
    {
    }
}