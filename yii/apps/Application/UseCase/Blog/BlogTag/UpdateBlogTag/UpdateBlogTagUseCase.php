<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\UpdateBlogTag;

use app\apps\Domain\Factory\BlogFactoryInterface;
use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;

class UpdateBlogTagUseCase
{
    public function __construct(private BlogFactoryInterface $blogFactory, private BlogTagRepositoryInterface $blogTagRepository)
    {
    }

    public function __invoke(UpdateBlogTagRequest $request): void
    {
        $blogTag = $this->blogFactory->createTag($request->slug, $request->name);

        $this->blogTagRepository->update($request->id, $blogTag);
    }
}