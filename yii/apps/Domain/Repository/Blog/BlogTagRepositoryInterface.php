<?php

namespace app\apps\Domain\Repository\Blog;

use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\ValueObject\StringValue;

interface BlogTagRepositoryInterface
{
    /**
     * @param array $ids
     * @return BlogTagEntity[]
     */
    public function findByIds(array $ids): array;

    public function findById(int $id): ?BlogTagEntity;

    public function findBySlug(StringValue $slug): ?BlogTagEntity;

    public function create(BlogTagEntity $blogTagEntity, ?int $oldId = null): void;

    public function update(int $id, BlogTagEntity $blogTagEntity): void;

    public function delete(int $id): void;

    /**
     * @return BlogTagEntity[]
     */
    public function all(): array;
}