<?php

namespace app\apps\Application\UseCase\Blog\Blog\BlogForm;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\Entity\BlogEntity;

class BlogFormResponse
{
    /**
     * @param BlogCategoryEntity[] $blogCategoryEntities
     * @param BlogTagEntity[] $blogTagEntities
     */
    public function __construct(public array $blogCategoryEntities, public array $blogTagEntities, public ?BlogEntity $blogEntity)
    {
    }
}