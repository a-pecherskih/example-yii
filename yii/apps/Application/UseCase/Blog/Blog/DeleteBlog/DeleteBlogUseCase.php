<?php

namespace app\apps\Application\UseCase\Blog\Blog\DeleteBlog;

use app\apps\Domain\Repository\Blog\BlogRepositoryInterface;

class DeleteBlogUseCase
{
    public function __construct(
        private readonly BlogRepositoryInterface $repository,
    )
    {
    }

    public function __invoke(DeleteBlogRequest $request): void
    {
        $this->repository->delete($request->id);
    }
}