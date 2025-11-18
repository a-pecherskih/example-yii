<?php

namespace app\apps\Infrastructure\Database\Repository\Blog;

use app\apps\Domain\Entity\Blog\BlogCategoryEntity;
use app\apps\Domain\Entity\Blog\BlogTagEntity;
use app\apps\Domain\Entity\BlogEntity;
use app\apps\Domain\Entity\FileEntity;
use app\apps\Domain\Entity\Filter\BlogFilterEntity;
use app\apps\Domain\Entity\Filter\SortEntity;
use app\apps\Domain\Repository\Blog\BlogRepositoryInterface;
use app\apps\Domain\Repository\FileRepositoryInterface;
use app\apps\Domain\ValueObject\Filter\OrderByDirectionType;
use app\apps\Domain\ValueObject\Filter\OrderByType\BlogOrderByType;
use app\apps\Infrastructure\Database\Models\Blog\BlogGalleryRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogLikeRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogToBlogCategoryRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogToBlogTagRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogVisitorRecord;
use app\apps\Infrastructure\Database\Models\BlogRecord;
use app\apps\Infrastructure\Database\Repository\BaseRepository;
use yii\db\Query;

class BlogRepository extends BaseRepository implements BlogRepositoryInterface
{
    public function __construct(private FileRepositoryInterface $fileRepository)
    {
    }

    public function create(BlogEntity $blogEntity, ?int $oldId = null): void
    {
        $this->createOrUpdate(new BlogRecord(), $blogEntity, $oldId);
    }

    public function update(int $id, BlogEntity $blogEntity): void
    {
        $record = BlogRecord::findOne(['id' => $id]);

        $this->createOrUpdate($record, $blogEntity);
    }

    public function createOrUpdate(BlogRecord $blogRecord, BlogEntity $blogEntity, ?int $oldId = null): void
    {
        $blogRecord->name = $blogEntity->getName();
        $blogRecord->slug = $blogEntity->getSlug();
        $blogRecord->preview_text = $blogEntity->getPreviewText();
        $blogRecord->detail_text = $blogEntity->getDetailText();
        $blogRecord->sort = $blogEntity->getSort() ?? 500;
        $blogRecord->is_active = $blogEntity->isActive();
        $blogRecord->is_archive = $blogEntity->isArchive();
        $blogRecord->is_event = false;
        $blogRecord->event_from = null;
        $blogRecord->event_to = null;

        if (!is_null($blogEntity->getBlogEventEntity())) {
            $blogRecord->is_event = true;
            $blogRecord->event_from = $blogEntity->getBlogEventEntity()->getFrom()->format("Y-m-d H:i:s");
            $blogRecord->event_to = $blogEntity->getBlogEventEntity()->getTo()->format("Y-m-d H:i:s");
        }

//        $blogRecord->preview_picture = $blogEntity->getPreviewPicture()?->getId();
//        $blogRecord->detail_picture = $blogEntity->getDetailPicture()?->getId();

        if (!is_null($blogEntity->getCreatedAt())) {
            $blogRecord->created_at = $blogEntity->getCreatedAt()->format("Y-m-d H:i:s");
        }

        $db = \Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            if (!is_null($blogRecord->id)) {
                $blogRecord->update();
                BlogToBlogCategoryRecord::deleteAll(['blog_id' => $blogRecord->id]);
                BlogToBlogTagRecord::deleteAll(['blog_id' => $blogRecord->id]);
                BlogGalleryRecord::deleteAll(['blog_id' => $blogRecord->id]);
            } else {
                $blogRecord->id = $oldId;
                $blogRecord->save();
            }


            if (count($blogEntity->getCategories()) > 0) {
                /** @var BlogCategoryEntity $category */
                foreach ($blogEntity->getCategories() as $category) {
                    $blogToCategoryRelation = new BlogToBlogCategoryRecord();
                    $blogToCategoryRelation->blog_id = $blogRecord->id;
                    $blogToCategoryRelation->category_id = $category->getId();
                    $blogToCategoryRelation->save();
                }
            }

            if (count($blogEntity->getTags()) > 0) {
                /** @var BlogTagEntity $tag */
                foreach ($blogEntity->getTags() as $tag) {
                    $blogTagRelation = new BlogToBlogTagRecord();
                    $blogTagRelation->blog_id = $blogRecord->id;
                    $blogTagRelation->tag_id = $tag->getId();
                    $blogTagRelation->save();
                }
            }

            if (count($blogEntity->getGallery()) > 0) {
                /** @var FileEntity $gallery */
                foreach ($blogEntity->getGallery() as $gallery) {
                    $blogTagRelation = new BlogGalleryRecord();
                    $blogTagRelation->blog_id = $blogRecord->id;
                    $blogTagRelation->file_id = $gallery->getId();
                    $blogTagRelation->save();
                }
            }

            $transaction->commit();
        } catch (\Exception|\Throwable $e) {
            $transaction->rollBack();

            throw  $e;
        }

        $this->setIdToEntityFromModel($blogEntity, $blogRecord);
    }

    public function addVisitorToBlog(int $blogId, int $userIp2Long, \DateTime $createdAt): void
    {
        $record = new BlogVisitorRecord();
        $record->blog_id = $blogId;
        $record->user_ip = $userIp2Long;
        $record->created_at = $createdAt->format('Y-m-d H:i:s');
        $record->save();
    }

    public function addLikeToBlog(int $blogId, int $userIp2Long, \DateTime $createdAt): void
    {
        $record = new BlogLikeRecord();
        $record->blog_id = $blogId;
        $record->user_ip = $userIp2Long;
        $record->created_at = $createdAt->format('Y-m-d H:i:s');
        $record->save();
    }

    public function findById(int $id): ?BlogEntity
    {
        $record = BlogRecord::find()
            ->where(['id' => $id])
            ->with(['categories', 'tags', 'previewPicture', 'detailPicture'])
            ->one();

        if (is_null($record)) return null;

        return $this->createBlogEntityFromRecord($record);
    }

    public function delete(int $id): void
    {
        $record = BlogRecord::findOne($id);

        if ($record->preview_picture) {
            $this->fileRepository->deleteById($record->preview_picture);
        }

        if ($record->detail_picture) {
            $this->fileRepository->deleteById($record->detail_picture);
        }

        $record->delete();
    }

    private function getBlogListQuery(BlogFilterEntity $blogFilterEntity)
    {
        $query = BlogRecord::find()
            ->select(['b.id'])
            ->alias('b')
            ->where(['is_active' => true]);

        if (!is_null($blogFilterEntity->getBlogCategoryEntity())) {
            $query->joinWith('categories c')
                ->where(['c.id' => $blogFilterEntity->getBlogCategoryEntity()->getId()]);
        }
        if (!is_null($blogFilterEntity->getBlogTagEntity())) {
            $query->joinWith('tags t')
                ->where(['t.id' => $blogFilterEntity->getBlogTagEntity()->getId()]);
        }

        return $query;
    }

    /**
     * @param BlogFilterEntity $blogFilterEntity
     * @return array|BlogEntity[]
     */
    public function getList(BlogFilterEntity $blogFilterEntity): array
    {
        $qIds = $this->getBlogListQuery($blogFilterEntity);

        $this->addOrderBy($blogFilterEntity->getSortEntity(), $qIds);

        $qIds = $qIds->limit($blogFilterEntity->getPaginationEntity()->getPerPage())
            ->offset($blogFilterEntity->getPaginationEntity()->getOffset());

        $ids = $qIds->all();

        $query = BlogRecord::find()
            ->alias('b')
            ->where(['in', 'id', array_column($ids, 'id')])
            ->with(['categories', 'tags', 'previewPicture', 'detailPicture']);

        $this->addOrderBy($blogFilterEntity->getSortEntity(), $query);

        $blogRecords = $query->all();

        $result = [];

        foreach ($blogRecords as $blogRecord) {
            $blogEntity = $this->createBlogEntityFromRecord($blogRecord);

            $result[] = $blogEntity;
        }

        return $result;
    }

    private function addOrderBy(SortEntity $sortEntity, Query $query): Query
    {
        $sortDirection = $sortEntity->getOrderByDirection() == OrderByDirectionType::ASC ? SORT_ASC : SORT_DESC;

        if ($sortEntity->getOrderBy() === BlogOrderByType::Date) {
            $query = $query->orderBy(['b.created_at' => $sortDirection]);
        }
        if ($sortEntity->getOrderBy() === BlogOrderByType::Popular) {

        }

        return $query;
    }

    public function setTotalListCount(BlogFilterEntity $blogFilterEntity): void
    {
        $query = $this->getBlogListQuery($blogFilterEntity);
        $count = $query->count();

        $blogFilterEntity->getPaginationEntity()->setTotalCount($count);
    }
}