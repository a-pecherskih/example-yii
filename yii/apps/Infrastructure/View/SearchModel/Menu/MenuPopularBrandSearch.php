<?php

namespace app\apps\Infrastructure\View\SearchModel\Menu;

use app\apps\Infrastructure\Database\Models\Menu\MenuPopularBrandRecord;
use app\apps\Infrastructure\View\SearchModel\BaseSearchModel;
use yii\data\ActiveDataProvider;

class MenuPopularBrandSearch extends BaseSearchModel
{
    /**
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search(array $params = []): ActiveDataProvider
    {
        $query = MenuPopularBrandRecord::find()
            ->with(['category', 'brand'])
            ->orderBy(['id' => SORT_DESC]);

        return new ActiveDataProvider([
            'query' => $query,
            'sort' => false
        ]);
    }
}