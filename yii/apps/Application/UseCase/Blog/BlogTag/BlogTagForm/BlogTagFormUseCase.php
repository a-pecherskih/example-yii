<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\BlogTagForm;

use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;

class BlogTagFormUseCase
{
    public function __construct(private BlogTagRepositoryInterface $blogTagRepository)
    {
    }

    public function __invoke(BlogTagFormRequest $request): BlogTagFormResponse
    {
        $blogCategoryEntity = null;

        if (!is_null($request->id)) {
            $blogCategoryEntity = $this->blogTagRepository->findById($request->id);
        }

        return new BlogTagFormResponse($blogCategoryEntity);
    }
}