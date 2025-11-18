<?php

namespace app\apps\Application\UseCase\Blog\GetBlogListWithFilter;

class GetBlogListWithFilter_CategoryResponse
{
    public function __construct(public string $name, public string $slug, public string $url)
    {
    }
}