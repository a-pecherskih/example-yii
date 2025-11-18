<?php

namespace app\apps\Application\UseCase\Blog\AddBlogVisitor;

use app\apps\Domain\Repository\Blog\BlogRepositoryInterface;

class AddBlogVisitorUseCase
{
    public function __construct(private BlogRepositoryInterface $blogRepository)
    {
    }

    public function __invoke(AddBlogVisitorRequest $request): void
    {
        $this->blogRepository->addVisitorToBlog($request->blogId, $request->userIp2Long, $request->createdAt ? new \DateTime($request->createdAt) : null);
    }
}