<?php

namespace app\apps\Application\UseCase\Blog\AddBlogVisitor;

class AddBlogVisitorRequest
{
    public function __construct(public int $blogId, public string $userIp2Long, public ?string $createdAt = null)
    {
    }
}