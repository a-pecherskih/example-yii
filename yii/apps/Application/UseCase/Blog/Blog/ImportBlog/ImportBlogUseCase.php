<?php

namespace app\apps\Application\UseCase\Blog\Blog\ImportBlog;

use app\apps\Domain\Factory\BlogFactoryInterface;
use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;
use app\apps\Domain\Repository\Blog\BlogRepositoryInterface;
use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;
use app\apps\Domain\Repository\FileRepositoryInterface;

class ImportBlogUseCase
{
    public function __construct(private BlogFactoryInterface             $blogFactory,
                                private BlogRepositoryInterface          $blogRepository,
                                private BlogCategoryRepositoryInterface  $blogCategoryRepository,
                                private BlogTagRepositoryInterface       $blogTagRepository,
                                private readonly FileRepositoryInterface $fileRepository
    )
    {
    }

    public function __invoke(ImportBlogRequest $request): void
    {
        $previewFileEntity = null;
        $detailFileEntity = null;
        $blogEventEntity = null;
        $categoryEntities = [];
        $tagEntities = [];
        $galleryFileEntities = [];

        if ($request->previewPicture) {
            $previewFileEntity = $this->fileRepository->findById($request->previewPicture);
        }
        if ($request->detailPicture) {
            $detailFileEntity = $this->fileRepository->findById($request->detailPicture);
        }

        if ($request->isEvent) {
            $blogEventEntity = $this->blogFactory->createEvent($request->eventFrom, $request->eventTo);
        }

        if (count($request->categoryIds)) {
            $categoryEntities = $this->blogCategoryRepository->findByIds($request->categoryIds);
        }
        if (count($request->tagIds)) {
            $tagEntities = $this->blogTagRepository->findByIds($request->tagIds);
        }
        if (count($request->galleryIds)) {
            $galleryFileEntities = $this->fileRepository->findByIds($request->galleryIds);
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
            sort: $request->sort ?? 500,
            categories: $categoryEntities,
            tags: $tagEntities,
            gallery: $galleryFileEntities,
            createdAt: $request->createdAt,
            updatedAt: $request->updatedAt,
        );

        $this->blogRepository->create($blogEntity, $request->id);
    }
}