<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\BlogCategoryForm;

class BlogCategoryFormRequest
{
    public function __construct(public ?int $id = null)
    {
    }
}