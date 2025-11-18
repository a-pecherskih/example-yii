<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\UpdateBlogCategory;

use app\apps\Domain\Factory\BlogFactoryInterface;
use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;

class UpdateBlogCategoryUseCase
{
    public function __construct(private BlogFactoryInterface $blogFactory, private BlogCategoryRepositoryInterface $blogCategoryRepository)
    {
    }

    public function __invoke(UpdateBlogCategoryRequest $request): void
    {
        $blogCategory = $this->blogFactory->createCategory($request->slug, $request->name, $request->isActive);

        $this->blogCategoryRepository->update($request->id, $blogCategory);
    }
}