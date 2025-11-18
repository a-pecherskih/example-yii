<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\BlogTagForm;

class BlogTagFormRequest
{
    public function __construct(public ?int $id = null)
    {
    }
}