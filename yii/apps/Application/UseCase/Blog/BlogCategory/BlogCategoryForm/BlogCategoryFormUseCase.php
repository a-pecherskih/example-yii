<?php

namespace app\apps\Application\UseCase\Blog\BlogCategory\BlogCategoryForm;

use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;

class BlogCategoryFormUseCase
{
    public function __construct(private BlogCategoryRepositoryInterface $blogCategoryRepository)
    {
    }

    public function __invoke(BlogCategoryFormRequest $request): BlogCategoryFormResponse
    {
        $blogCategoryEntity = null;

        if (!is_null($request->id)) {
            $blogCategoryEntity = $this->blogCategoryRepository->findById($request->id);
        }

        return new BlogCategoryFormResponse($blogCategoryEntity);
    }
}