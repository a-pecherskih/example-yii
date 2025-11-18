<?php

namespace app\apps\Application\UseCase\Blog\GetBlogListWithFilter;

class GetBlogListWithFilter_SortResponse
{
    public function __construct(public string $name, public string $value, public bool $active)
    {
    }
}