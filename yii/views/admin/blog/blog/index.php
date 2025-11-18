<?php

use app\apps\Infrastructure\Database\Models\BlogRecord;
use dmstr\widgets\Alert;
use kartik\dialog\Dialog;
use kartik\grid\ActionColumn;
use kartik\grid\DataColumn;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\helpers\Html;

/* @var $searchModel \app\apps\Infrastructure\View\SearchModel\Blog\BlogSearchModel */

echo GridView::widget([
    'dataProvider' => $searchModel->search(Yii::$app->request->queryParams),
    'filterModel' => $searchModel,
    'pjax' => true,
    'pjaxSettings' => [
        'options' => [
            'id' => 'blog-pjax'
        ],
    ],
    'containerOptions' => ['style' => 'overflow: auto; font-size: 12px;'], // only set when $responsive = false
    'headerRowOptions' => ['class' => 'kartik-sheet-style'],
    'filterRowOptions' => ['class' => 'kartik-sheet-style'],
    'toolbar' => [
        ['content' =>
            Html::a('Новый пост', ['create'], ['class' => 'btn btn-success'])
        ],
    ],
    'bordered' => true,
    'striped' => false,
    'condensed' => true,
    'responsive' => false,
    'hover' => true,
    'panel' => [
        'type' => GridView::TYPE_PRIMARY,
        'heading' => 'Список постов',
    ],
    'panelTemplate' => '<div class="{prefix}{type} {solid}">{panelHeading}<div class="box-body">'
        . Alert::widget([
//                'delay' => 3000
        ])
        . Html::tag('br')
        . '{panelBefore}{items}{panelAfter}</div>{panelFooter}</div>',
    'persistResize' => false,
    'pager' => [
        'firstPageLabel' => 'First',
        'lastPageLabel' => 'Last',
    ],
    'columns' => [
        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{update}',
            'headerOptions' => ['width' => '30'],
            'buttons' => [
                'update' => function ($url) {
                    return Html::a(
                        '<i class="fa fa-pencil-alt"></i>',
                        $url,
                        [
                            'class' => 'btn btn-xs btn-warning',
                        ]);
                },
            ],
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'id',
            'label' => 'ID',
            'format' => 'raw',
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_LEFT,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'name',
            'label' => 'Название'
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_LEFT,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'slug',
            'label' => 'Символьный код'
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_LEFT,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'active',
            'label' => 'Категория',
            'format' => 'raw',
            'value' => function (BlogRecord $model) {
                $names = array_column($model->categories, 'name');
                return implode(', ', $names);
            }
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_LEFT,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'active',
            'label' => 'Теги',
            'format' => 'raw',
            'value' => function (BlogRecord $model) {
                $names = array_column($model->tags, 'name');
                return implode(', ', $names);
            }
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'active',
            'label' => 'Активность',
            'format' => 'raw',
            'value' => function (BlogRecord $model) use ($searchModel) {
                return $searchModel->getBooleanText($model->is_active);
            }
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'active',
            'label' => 'Архив',
            'format' => 'raw',
            'value' => function (BlogRecord $model) use ($searchModel) {
                return $searchModel->getBooleanText($model->is_archive);
            }
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'active',
            'label' => 'Событие',
            'format' => 'raw',
            'value' => function (BlogRecord $model) use ($searchModel) {
                return $searchModel->getBooleanText($model->is_event);
            }
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'likeCount',
            'label' => 'Лайки',
            'format' => 'raw',
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'visitorCount',
            'label' => 'Просмотры',
            'format' => 'raw',
        ],
        [
            'class' => DataColumn::class,
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'created_at',
            'label' => 'Дата создания',
            'format' => 'date',
        ],
        //Удаление
        [
            'class' => ActionColumn::class,
            'template' => '{delete}',
            'width' => '30px',
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'visibleButtons' => [
                'delete' => function () {
                    return true;
                },
            ],
            'buttons' => [
                'delete' => function ($url) {

                    return Html::a('<i class="fa fa-trash"></i>',
                        'javascript:void(0);',
                        [
                            'class' => 'btn btn-xs btn-danger ajax-submit',
                            'title' => 'Удаление поста',
                            'data' => [
                                'pjax' => 0,
                                'confirm-message' => 'Вы действительно желаете удалить пост?',
                                'href' => $url,
                            ]
                        ]);
                }
            ]
        ],
    ],
]);