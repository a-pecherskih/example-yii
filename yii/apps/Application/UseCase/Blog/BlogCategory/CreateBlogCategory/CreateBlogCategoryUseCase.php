<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\CreateBlogCategory;

use app\apps\Domain\Factory\BlogFactoryInterface;
use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;

class CreateBlogCategoryUseCase
{
    public function __construct(private BlogFactoryInterface $blogFactory, private BlogCategoryRepositoryInterface $blogCategoryRepository)
    {
    }

    public function __invoke(CreateBlogCategoryRequest $request): void
    {
        $blogCategory = $this->blogFactory->createCategory($request->slug, $request->name, $request->isActive);

        $this->blogCategoryRepository->create($blogCategory, $request->oldId);
    }
}