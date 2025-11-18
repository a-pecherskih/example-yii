<?php

namespace app\apps\Application\UseCase\Blog\BlogTag\CreateBlogTag;

use app\apps\Domain\Factory\BlogFactoryInterface;
use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;

class CreateBlogTagUseCase
{
    public function __construct(private BlogFactoryInterface $blogFactory, private BlogTagRepositoryInterface $blogTagRepository)
    {
    }

    public function __invoke(CreateBlogTagRequest $request): void
    {
        $blogTag = $this->blogFactory->createTag($request->slug, $request->name);

        $this->blogTagRepository->create($blogTag, $request->oldId);
    }
}