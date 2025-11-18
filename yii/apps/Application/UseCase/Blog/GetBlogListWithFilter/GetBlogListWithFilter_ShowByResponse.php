<?php

namespace app\apps\Application\UseCase\Blog\GetBlogListWithFilter;

class GetBlogListWithFilter_ShowByResponse
{
    public function __construct(public string $name, public int $value, public bool $active)
    {
    }
}