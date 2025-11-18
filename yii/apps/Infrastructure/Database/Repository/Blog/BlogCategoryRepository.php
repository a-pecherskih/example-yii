<?php

namespace app\apps\Infrastructure\Database\Repository\Blog;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Repository\Blog\BlogCategoryRepositoryInterface;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Infrastructure\Database\Models\Blog\BlogCategoryRecord;
use app\apps\Infrastructure\Database\Repository\BaseRepository;

class BlogCategoryRepository extends BaseRepository implements BlogCategoryRepositoryInterface
{
    public function create(BlogCategoryEntity $blogCategoryEntity, ?int $oldId = null): void
    {
        $this->createOrUpdate(new BlogCategoryRecord(), $blogCategoryEntity, $oldId);
    }

    public function update(int $id, BlogCategoryEntity $blogCategoryEntity): void
    {
        $record = BlogCategoryRecord::findOne(['id' => $id]);

        $this->createOrUpdate($record, $blogCategoryEntity);
    }

    private function createOrUpdate(BlogCategoryRecord $blogCategoryRecord, BlogCategoryEntity $blogCategoryEntity, ?int $oldId = null)
    {
        $blogCategoryRecord->name = $blogCategoryEntity->getName();
        $blogCategoryRecord->slug = $blogCategoryEntity->getSlug();
        $blogCategoryRecord->is_active = $blogCategoryEntity->isActive();

        if (!is_null($blogCategoryRecord->id)) {
            $blogCategoryRecord->update();
        } else {
            $blogCategoryRecord->id = $oldId;
            $blogCategoryRecord->save();
        }

        $this->setIdToEntityFromModel($blogCategoryEntity, $blogCategoryRecord);
    }

    public function findById(int $id): ?BlogCategoryEntity
    {
        $record = BlogCategoryRecord::findOne($id);

        if (is_null($record)) return null;

        return $this->createBlogCategoryEntityFromRecord($record);
    }

    public function findBySlug(StringValue $slug): ?BlogCategoryEntity
    {
        $record = BlogCategoryRecord::findOne(['slug' => $slug->getValue()]);

        if (is_null($record)) return null;

        return $this->createBlogCategoryEntityFromRecord($record);
    }

    public function findByIds(array $ids): array
    {
        $records = BlogCategoryRecord::find()->where(['in', 'id', $ids])->all();

        return $this->createEntitiesFromRecords($records);
    }

    private function createEntitiesFromRecords(array $records): array
    {
        $result = [];

        foreach ($records as $record) {
            $result[] = $this->createBlogCategoryEntityFromRecord($record);
        }

        return $result;
    }

    public function delete(int $id): void
    {
        BlogCategoryRecord::deleteAll(['id' => $id]);
    }

    public function all(): array
    {
        $records = BlogCategoryRecord::find()->all();

        return $this->createEntitiesFromRecords($records);
    }

    public function getActive(): array
    {
        $records = BlogCategoryRecord::find()
            ->where(['is_active' => true])
            ->all();

        return $this->createEntitiesFromRecords($records);
    }
}