<?php

namespace app\apps\Application\UseCase\Blog\Blog\DeleteBlog;

class DeleteBlogRequest
{
    public function __construct(public int $id)
    {
    }
}