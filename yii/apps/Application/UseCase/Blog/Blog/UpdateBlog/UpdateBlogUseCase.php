<?php

namespace app\apps\Application\UseCase\Blog\Blog\UpdateBlog;

use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;
use app\apps\Domain\Repository\Blog\BlogRepositoryInterface;
use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;
use app\apps\Infrastructure\Factory\BlogFactory;

class UpdateBlogUseCase
{
    public function __construct(
        private BlogFactory                     $blogFactory,
        private BlogRepositoryInterface         $blogRepository,
        private BlogCategoryRepositoryInterface $blogCategoryRepository,
        private BlogTagRepositoryInterface      $blogTagRepository
    )
    {
    }

    public function __invoke(UpdateBlogRequest $request): UpdateBlogResponse
    {
        $previewFileEntity = null;
        $detailFileEntity = null;
        $blogEventEntity = null;
        $categoryEntities = [];
        $tagEntities = [];
        $galleryFileEntities = [];

        if ($request->isEvent) {
            $blogEventEntity = $this->blogFactory->createEvent($request->eventFrom, $request->eventTo);
        }

        if (count($request->categoryIds)) {
            $categoryEntities = $this->blogCategoryRepository->findByIds($request->categoryIds);
        }
        if (count($request->tagIds)) {
            $tagEntities = $this->blogTagRepository->findByIds($request->tagIds);
        }

        $blogEntity = $this->blogFactory->create(
            slug: $request->slug,
            name: $request->name,
            previewText: $request->previewText,
            detailText: $request->detailText,
            isActive: $request->isActive,
            isArchive: $request->isArchive,
            blogEventEntity: $blogEventEntity,
            previewPicture: $previewFileEntity,
            detailPicture: $detailFileEntity,
            sort: $request->sort,
            categories: $categoryEntities,
            tags: $tagEntities,
            gallery: $galleryFileEntities,
            createdAt: $request->createdAt,
        );

        $this->blogRepository->update($request->id, $blogEntity);

        return new UpdateBlogResponse($blogEntity);
    }
}