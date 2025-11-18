<?php

namespace app\apps\Infrastructure\View\SearchModel\Blog;

use app\apps\Infrastructure\Database\Models\Blog\BlogTagRecord;
use yii\data\ActiveDataProvider;

class BlogTagSearchModel
{
    /**
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search(array $params = []): ActiveDataProvider
    {
        $query = BlogTagRecord::find()
            ->orderBy(['id' => SORT_DESC]);

        return new ActiveDataProvider([
            'query' => $query,
            'sort' => false
        ]);
    }
}