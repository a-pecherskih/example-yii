<?php

namespace app\apps\Application\UseCase\Blog\BlogLike\AddBlogLike;

use app\apps\Domain\Repository\Blog\BlogRepositoryInterface;

class AddBlogLikeUseCase
{
    public function __construct(private BlogRepositoryInterface $blogRepository)
    {
    }

    public function __invoke(AddBlogLikeRequest $request): void
    {
        $this->blogRepository->addLikeToBlog($request->blogId, $request->userIp2Long, $request->createdAt ? new \DateTime($request->createdAt) : null);
    }
}