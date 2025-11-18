<?php

namespace app\apps\Infrastructure\View\SearchModel\Blog;

use app\apps\Infrastructure\Database\Models\Blog\BlogLikeRecord;
use app\apps\Infrastructure\Database\Models\Blog\BlogVisitorRecord;
use app\apps\Infrastructure\Database\Models\BlogRecord;
use app\apps\Infrastructure\View\SearchModel\BaseSearchModel;
use yii\data\ActiveDataProvider;

class BlogSearchModel extends BaseSearchModel
{
    public $name;
    public $slug;

    public function rules(): array
    {
        return [
            [['slug', 'name'], 'string'],
        ];
    }

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search(array $params = []): ActiveDataProvider
    {
        $query = BlogRecord::find()
            ->alias('b')
            ->select([
                'b.*',
                '(select COUNT(bl.id) from ' . BlogLikeRecord::tableName() . ' as bl where bl.blog_id = b.id) AS likeCountCol',
                '(select COUNT(bv.id) from ' . BlogVisitorRecord::tableName() . ' as bv where bv.blog_id = b.id) AS visitorCountCol',
            ])
            ->groupBy('b.id')
            ->with(['categories', 'tags']);

        if ($this->load($params) && $this->validate()) {
            $query->andFilterWhere(['like', 'b.slug', $this->slug]);
            $query->andFilterWhere(['like', 'b.name', $this->name]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'created_at',
                ],
                'defaultOrder' => ['created_at' => SORT_DESC]
            ]
        ]);

        $dataProvider->sort->attributes['likeCount'] = [
            'asc' => ['likeCountCol' => SORT_ASC],
            'desc' => ['likeCountCol' => SORT_DESC],
        ];

        $dataProvider->sort->attributes['visitorCount'] = [
            'asc' => ['visitorCountCol' => SORT_ASC],
            'desc' => ['visitorCountCol' => SORT_DESC],
        ];

        return $dataProvider;
    }
}