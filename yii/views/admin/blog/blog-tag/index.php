<?php

use app\apps\Infrastructure\Database\Models\Blog\BlogCategoryRecord;
use dmstr\widgets\Alert;
use kartik\dialog\Dialog;
use kartik\grid\ActionColumn;
use kartik\grid\DataColumn;
use kartik\grid\GridView;
use yii\bootstrap\Modal;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $searchModel \app\apps\Infrastructure\View\SearchModel\Blog\BlogCategorySearchModel */

echo GridView::widget([
    'dataProvider' => $searchModel->search(),
    'filterModel' => $searchModel,
    'pjax' => true,
    'pjaxSettings' => [
        'options' => [
            'id' => 'blog-tag-pjax'
        ],
    ],
    'containerOptions' => ['style' => 'overflow: auto; font-size: 12px;'], // only set when $responsive = false
    'headerRowOptions' => ['class' => 'kartik-sheet-style'],
    'filterRowOptions' => ['class' => 'kartik-sheet-style'],
    'toolbar' => [
        ['content' =>
            Html::a(
                '<i class="fa fa-plus"></i> Добавить тег поста',
                'javascript:void(0);',
                [
                    'class' => 'btn btn-success',
                    'title' => 'Добавление нового бренда',
                    'data' => [
                        'pjax' => 0,
                        'pjax-id' => 'blog-tag-pjax',
                        'toggle' => 'modal',
                        'target' => '#grid-modal',
                        'title' => 'Добавление нового бренда',
                        'href' => Url::to(['create']),
                    ]
                ]
            ),
        ],
    ],
    'bordered' => true,
    'striped' => false,
    'condensed' => true,
    'responsive' => false,
    'hover' => true,
    'panel' => [
        'type' => GridView::TYPE_PRIMARY,
        'heading' => 'Список брендов',
    ],
    'panelTemplate' => '<div class="{prefix}{type} {solid}">{panelHeading}<div class="box-body">'
        . Alert::widget([
//                'delay' => 3000
        ])
        . Html::tag('br')
        . '{panelBefore}{items}{panelAfter}</div>{panelFooter}</div>',
    'persistResize' => false,
    'columns' => [
        [
            'class' => ActionColumn::class,
            'width' => '90px',
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'template' => '{update}',
            'visibleButtons' => [
                'update' => function () {
                    return true;
                },
            ],
            'buttons' => [
                'update' => function ($url) {

                    return Html::a('<i class="fa fa-pencil-alt"></i>',
                        'javascript:void(0);',
                        [
                            'class' => 'btn btn-xs btn-warning',
                            'title' => 'Редактирование тега поста',
                            'data' => [
                                'pjax' => 0,
                                'pjax-id' => 'blog-tag-pjax',
                                'toggle' => 'modal',
                                'target' => '#grid-modal',
                                'title' => 'Редактирование тега поста',
                                'href' => $url,
                            ]
                        ]);
                }
            ]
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
            'hAlign' => GridView::ALIGN_CENTER,
            'vAlign' => GridView::ALIGN_TOP,
            'attribute' => 'blogCount',
            'label' => 'Количество постов',
            'format' => 'raw',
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
                            'title' => 'Удаление бренда',
                            'data' => [
                                'pjax' => 0,
                                'confirm-message' => 'Вы действительно желаете удалить бренд?',
                                'href' => $url,
                            ]
                        ]);
                }
            ]
        ],
    ],
]);