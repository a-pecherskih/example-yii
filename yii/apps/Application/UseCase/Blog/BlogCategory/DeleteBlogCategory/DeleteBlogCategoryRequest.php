<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\DeleteBlogCategory;

class DeleteBlogCategoryRequest
{
    public function __construct(public int $id)
    {
    }
}