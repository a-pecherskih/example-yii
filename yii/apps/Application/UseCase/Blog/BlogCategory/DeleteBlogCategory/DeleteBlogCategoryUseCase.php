<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\DeleteBlogCategory;

use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;

class DeleteBlogCategoryUseCase
{
    public function __construct(
        private readonly BlogCategoryRepositoryInterface $repository,
    )
    {
    }

    public function __invoke(DeleteBlogCategoryRequest $request): void
    {
        $this->repository->delete($request->id);
    }
}