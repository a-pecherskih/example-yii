<?php

namespace app\apps\Application\Gateway\Blog;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\Entity\BlogEntity;
use app\apps\Domain\Entity\Filter\BlogFilterEntity;

class BlogGatewayRequest
{
    /**
     * @param BlogFilterEntity $filterEntity
     * @param BlogEntity[] $blogs
     * @param BlogCategoryEntity[] $blogCategoryEntities
     * @param BlogTagEntity[] $blogTagEntities
     */
    public function __construct(public BlogFilterEntity $filterEntity, public array $blogs, public array $blogCategoryEntities, public array $blogTagEntities)
    {
    }
}