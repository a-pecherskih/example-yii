<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\DeleteBlogTag;

use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;

class DeleteBlogTagUseCase
{
    public function __construct(
        private readonly BlogTagRepositoryInterface $repository,
    )
    {
    }

    public function __invoke(DeleteBlogTagRequest $request): void
    {
        $this->repository->delete($request->id);
    }
}