<?php

namespace app\apps\Application\UseCase\Blog\BlogLike\AddBlogLike;

class AddBlogLikeRequest
{
    public function __construct(public int $blogId, public int $userIp2Long, public ?string $createdAt = null)
    {
    }
}