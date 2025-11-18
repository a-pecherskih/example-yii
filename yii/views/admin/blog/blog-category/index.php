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
            'id' => 'blog-category-pjax'
        ],
    ],
    'containerOptions' => ['style' => 'overflow: auto; font-size: 12px;'], // only set when $responsive = false
    'headerRowOptions' => ['class' => 'kartik-sheet-style'],
    'filterRowOptions' => ['class' => 'kartik-sheet-style'],
    'toolbar' => [
        ['content' =>
            Html::a(
                '<i class="fa fa-plus"></i> Добавить категорию поста',
                'javascript:void(0);',
                [
                    'class' => 'btn btn-success',
                    'title' => 'Добавление новой категории поста',
                    'data' => [
                        'pjax' => 0,
                        'pjax-id' => 'blog-category-pjax',
                        'toggle' => 'modal',
                        'target' => '#grid-modal',
                        'title' => 'Добавление новой категории поста',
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
        'heading' => 'Список категорий постов',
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
                            'title' => 'Редактирование категории поста',
                            'data' => [
                                'pjax' => 0,
                                'pjax-id' => 'blog-category-pjax',
                                'toggle' => 'modal',
                                'target' => '#grid-modal',
                                'title' => 'Редактирование категории поста',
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
            'attribute' => 'is_active',
            'label' => 'Активность',
            'format' => 'raw',
            'value' => function (BlogCategoryRecord $model) use ($searchModel) {
                return $searchModel->getBooleanText($model->is_active);
            }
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
                            'title' => 'Удаление категории поста',
                            'data' => [
                                'pjax' => 0,
                                'confirm-message' => 'Вы действительно желаете удалить категорию поста?',
                                'href' => $url,
                            ]
                        ]);
                }
            ]
        ],
    ],
]);

echo Modal::class::widget([
    'id' => 'grid-modal',
    'size' => 'modal-lg',
    'header' => '<h3 class="modal-title"></h3>'
]);

echo Dialog::widget();

/** @noinspection JSUnusedLocalSymbols */
/** @noinspection ES6ConvertVarToLetConst */
/** @noinspection EqualityComparisonWithCoercionJS */
/** @noinspection JSUnresolvedVariable */
/** @noinspection JSJQueryEfficiency */
/** @noinspection JSUnresolvedFunction */
/** @noinspection JSCheckFunctionSignatures */
$this->registerJs(<<<JS
!function ($) {
    $(function() { 
        
        $.fn.modal.Constructor.prototype.enforceFocus = function() {};
    
        $("#grid-modal")
        .on("show.bs.modal", function(e) {
            
            var link = $(e.relatedTarget),
                el = $(this);
                
            if (link.data('target') == '#grid-modal') {
                        
                el.find("h3.modal-title").text(link.data('title'));
            
                el.find(".modal-body").html('').load(link.data("href"), function() {
                
                    el.find(".modal-body form").attr('data-pjax-container', link.data('pjax-id'));
                });
            }
        })  
        .on('submit', 'form', function(e) {
        
            e.preventDefault();
            
            var form = $(this),
                pjaxContainer = form.data('pjax-container'),
                formData = new FormData(form[0]);
                
            $.ajax({
                url: form.attr('action'),
                type: form.attr('method'),
                data: formData,
                processData: false,
                contentType: false,
                cache:false,
                'success': function(res){
                    
                    if (res.success) {
                        
                        $('#grid-modal').modal("toggle");
                        
                        if (pjaxContainer) {
                        
                            $.pjax.reload({container:"#"+pjaxContainer});
                        } else {
                        
                            location.reload();
                        } 
                        
                    } else {
                        
                        $('#grid-modal').find(".modal-body").html(res);
                        $('#grid-modal').find(".modal-body form").attr('data-pjax-container', pjaxContainer);
                    } 
                },
                'error': function(){
                    
                   console.log('internal server error');
                }
            });
            
            return false;
        })
        .on('click', 'a.cancel-button', function(e) {
            
            e.preventDefault();
            $('#grid-modal').modal("toggle");
        });
                
       $('body').on('click', 'a.ajax-submit', function(e) {
            
             e.preventDefault();
            
            var href = $(this).data('href'),
                confirm = $(this).data('confirm-message'),
                pjaxContainer = $(this).data('pjax-id');
            
            if (confirm) {
                krajeeDialog.confirm(confirm, function(result) {
                    
                    if(result){
                        
                        $.ajax({
                            url: href,
                            type: 'post',
                            'success': function(res){
                                
                                if (res.success) {
                                    
                                    if (pjaxContainer) {
                                    
                                        $.pjax.reload({container:"#"+pjaxContainer});
                                    } else {
                                    
                                        location.reload();
                                    } 
                                } 
                            }
                        });
                    }
                });
            } else {
            
                $.ajax({
                    url: href,
                    type: 'post',
                    'success': function(res){
                        
                        if (res.success) {
                            
                            if (pjaxContainer) {
                            
                                $.pjax.reload({container:"#"+pjaxContainer});
                            } else {
                            
                                location.reload();
                            } 
                        } 
                    }
                });
            }
        })
    });
}(window.jQuery)
JS
    , \yii\web\View::POS_END);

