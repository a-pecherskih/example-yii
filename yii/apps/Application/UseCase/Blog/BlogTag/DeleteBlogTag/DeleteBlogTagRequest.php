<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\DeleteBlogTag;

class DeleteBlogTagRequest
{
    public function __construct(public int $id)
    {
    }
}