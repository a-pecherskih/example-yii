<?php

namespace app\apps\Infrastructure\Database\Models;

use app\apps\Infrastructure\Database\Models\Blog\BlogCategoryRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogGalleryRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogLikeRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogTagRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogToBlogCategoryRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogToBlogTagRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogVisitorRecord;

class BlogRecord extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return '{{%blogs}}';
    }

    public function update($runValidation = true, $attributeNames = null)
    {
        if ($runValidation && !$this->validate($attributeNames)) {
            \Yii::info('Model not updated due to validation error.', __METHOD__);
            return false;
        }

        if (!$this->isTransactional(self::OP_UPDATE)) {
            return $this->updateInternal($attributeNames);
        }

        $transaction = static::getDb()->beginTransaction();
        try {
            $result = $this->updateInternal($attributeNames);
            if ($result === false) {
                $transaction->rollBack();
            } else {
                $transaction->commit();
            }

            return $result;
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function getPreviewPicture()
    {
        return $this->hasOne(FileRecord::class, ['id' => 'preview_picture']);
    }

    public function getDetailPicture()
    {
        return $this->hasOne(FileRecord::class, ['id' => 'detail_picture']);
    }

    public function getGallery()
    {
        return $this->hasMany(FileRecord::class, ['id' => 'file_id'])->viaTable(BlogGalleryRecord::tableName(), ['blog_id' => 'id']);
    }

    public function getCategories()
    {
        return $this->hasMany(BlogCategoryRecord::class, ['id' => 'category_id'])->viaTable(BlogToBlogCategoryRecord::tableName(), ['blog_id' => 'id']);
    }

    public function getTags()
    {
        return $this->hasMany(BlogTagRecord::class, ['id' => 'tag_id'])->viaTable(BlogToBlogTagRecord::tableName(), ['blog_id' => 'id']);
    }

    public function getLikes()
    {
        return $this->hasMany(BlogLikeRecord::class, ['blog_id' => 'id']);
    }

    public function getLikeCount()
    {
        return $this->hasMany(BlogLikeRecord::class, ['blog_id' => 'id'])->count();
    }

    public function getVisitors()
    {
        return $this->hasMany(BlogVisitorRecord::class, ['blog_id' => 'id']);
    }

    public function getVisitorCount()
    {
        return $this->hasMany(BlogVisitorRecord::class, ['blog_id' => 'id'])->count();
    }
}