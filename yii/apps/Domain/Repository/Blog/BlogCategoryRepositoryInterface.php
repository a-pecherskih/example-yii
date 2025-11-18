<?php

namespace app\apps\Domain\Repository\Blog;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\ValueObject\StringValue;

interface BlogCategoryRepositoryInterface
{
    /**
     * @param array $ids
     * @return BlogCategoryEntity[]
     */
    public function findByIds(array $ids): array;
    public function findById(int $id): ?BlogCategoryEntity;
    public function findBySlug(StringValue $slug): ?BlogCategoryEntity;
    public function create(BlogCategoryEntity $blogCategoryEntity, int $oldId = null): void;
    public function update(int $id, BlogCategoryEntity $blogCategoryEntity): void;
    public function delete(int $id): void;

    /**
     * @return BlogCategoryEntity[]
     */
    public function all(): array;
    /**
     * @return BlogCategoryEntity[]
     */
    public function getActive(): array;

}