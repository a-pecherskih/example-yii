<?php

namespace app\apps\Application\UseCase\Blog\Blog\BlogForm;

use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;
use app\apps\Domain\Repository\Blog\BlogRepositoryInterface;
use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;

class BlogFormUseCase
{
    public function __construct(
        private BlogRepositoryInterface         $blogRepository,
        private BlogCategoryRepositoryInterface $blogCategoryRepository,
        private BlogTagRepositoryInterface      $blogTagRepository
    )
    {
    }

    public function __invoke(BlogFormRequest $request): BlogFormResponse
    {
        $blogEntity = null;
        $blogCategoryEntities = $this->blogCategoryRepository->all();
        $blogTagEntities = $this->blogTagRepository->all();

        if (!is_null($request->id)) {
            $blogEntity = $this->blogRepository->findById($request->id);
        }

        return new BlogFormResponse($blogCategoryEntities, $blogTagEntities, $blogEntity);
    }
}