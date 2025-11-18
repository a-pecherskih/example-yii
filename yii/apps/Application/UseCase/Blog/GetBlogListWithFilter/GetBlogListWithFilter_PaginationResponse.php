<?php

namespace app\apps\Application\UseCase\Blog\GetBlogListWithFilter;

class GetBlogListWithFilter_PaginationResponse
{
    public function __construct(public int $page, public int $perPage, public int $total)
    {
    }
}