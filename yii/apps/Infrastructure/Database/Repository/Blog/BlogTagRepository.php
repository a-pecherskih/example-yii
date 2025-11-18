<?php

namespace app\apps\Infrastructure\Database\Repository\Blog;

use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\Repository\Blog\BlogTagRepositoryInterface;
use app\apps\Domain\ValueObject\StringValue;
use app\apps\Infrastructure\Database\Models\Blog\BlogTagRecord;
use app\apps\Infrastructure\Database\Repository\BaseRepository;

class BlogTagRepository extends BaseRepository implements BlogTagRepositoryInterface
{
    public function create(BlogTagEntity $blogTagEntity, ?int $oldId = null): void
    {
        $this->updateOrCreate(new BlogTagRecord(), $blogTagEntity, $oldId);

    }

    public function update(int $id, BlogTagEntity $blogTagEntity): void
    {
        $record = BlogTagRecord::findOne(['id' => $id]);

        $this->updateOrCreate($record, $blogTagEntity);
    }

    private function updateOrCreate(BlogTagRecord $blogTagRecord, BlogTagEntity $blogTagEntity, ?int $oldId = null): void
    {
        $blogTagRecord->name = $blogTagEntity->getName();
        $blogTagRecord->slug = $blogTagEntity->getSlug();

        if (!is_null($blogTagRecord->id)) {
            $blogTagRecord->update();
        } else {
            $blogTagRecord->id = $oldId;
            $blogTagRecord->save();
        }

        $this->setIdToEntityFromModel($blogTagEntity, $blogTagRecord);
    }

    public function findById(int $id): ?BlogTagEntity
    {
        $record = BlogTagRecord::findOne($id);

        if (is_null($record)) return null;

        return $this->createBlogTagEntityFromRecord($record);
    }

    public function findBySlug(StringValue $slug): ?BlogTagEntity
    {
        $record = BlogTagRecord::findOne(['slug' => $slug->getValue()]);

        if (is_null($record)) return null;

        return $this->createBlogTagEntityFromRecord($record);
    }

    public function findByIds(array $ids): array
    {
        $records = BlogTagRecord::find()->where(['in', 'id', $ids])->all();

        return $this->createEntitiesFromRecords($records);
    }

    private function createEntitiesFromRecords(array $records): array
    {
        $result = [];

        foreach ($records as $record) {
            $result[] = $this->createBlogTagEntityFromRecord($record);
        }

        return $result;
    }

    public function delete(int $id): void
    {
        BlogTagRecord::deleteAll(['id' => $id]);
    }

    public function all(): array
    {
        $records = BlogTagRecord::find()->all();

        return $this->createEntitiesFromRecords($records);
    }
}