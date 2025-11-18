<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\UpdateBlogTag;

class UpdateBlogTagRequest
{
    public function __construct(public int $id, public string $name, public string $slug)
    {
    }
}