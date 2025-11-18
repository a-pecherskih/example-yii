<?php

namespace app\apps\Application\UseCase\Blog\Blog\BlogForm;

class BlogFormRequest
{
    public function __construct(public ?int $id = null)
    {
    }
}