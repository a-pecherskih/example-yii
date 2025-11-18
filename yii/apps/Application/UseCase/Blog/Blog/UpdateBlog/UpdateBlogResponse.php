<?php

namespace app\apps\Application\UseCase\Blog\Blog\UpdateBlog;

use app\apps\Domain\Entity\BlogEntity;

class UpdateBlogResponse
{
    public function __construct(public BlogEntity $blogEntity)
    {
    }
}