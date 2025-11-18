<?php

namespace app\apps\Infrastructure\View\SearchModel\Blog;

use app\apps\Infrastructure\Database\Models\Blog\BlogCategoryRecord;
use app\apps\Infrastructure\View\SearchModel\BaseSearchModel;
use yii\data\ActiveDataProvider;

class BlogCategorySearchModel extends BaseSearchModel
{
    /**
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search(array $params = []): ActiveDataProvider
    {
        $query = BlogCategoryRecord::find()
            ->orderBy(['id' => SORT_DESC]);

        return new ActiveDataProvider([
            'query' => $query,
            'sort' => false
        ]);
    }
}