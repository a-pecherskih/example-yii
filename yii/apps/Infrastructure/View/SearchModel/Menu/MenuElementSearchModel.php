<?php

namespace app\apps\Infrastructure\View\SearchModel\Menu;

use app\apps\Infrastructure\Database\Models\Menu\MenuElementRecord;
use app\apps\Infrastructure\View\SearchModel\BaseSearchModel;
use yii\data\ActiveDataProvider;

class MenuElementSearchModel extends BaseSearchModel
{
    public $menu_element;

    /**
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search(array $params = []): ActiveDataProvider
    {
        $query = MenuElementRecord::find()
            ->orderBy(['sort' => SORT_ASC]);

        return new ActiveDataProvider([
            'query' => $query,
            'sort' => false
        ]);
    }
}