<?php

namespace app\apps\Application\UseCase\Blog\Blog\CreateBlog;

use app\apps\Domain\Entity\BlogEntity;

class CreateBlogResponse
{
    public function __construct(public BlogEntity $blogEntity)
    {
    }
}