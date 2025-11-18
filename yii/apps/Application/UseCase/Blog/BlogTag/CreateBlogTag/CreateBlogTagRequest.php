<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\CreateBlogTag;

class CreateBlogTagRequest
{
    public function __construct(
        public string $name,
        public string $slug,
        public ?int $oldId = null
    )
    {
    }
}