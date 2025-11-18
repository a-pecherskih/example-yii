<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\BlogTagForm;

use app\apps\Domain\Entity\Blog\BlogTagEntity;

class BlogTagFormResponse
{
    public function __construct(public ?BlogTagEntity $blogTagEntity)
    {
    }
}