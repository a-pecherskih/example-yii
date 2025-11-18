<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\BlogCategoryForm;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;

class BlogCategoryFormResponse
{
    public function __construct(public ?BlogCategoryEntity $blogCategoryEntity)
    {
    }
}