<?php

use kartik\form\ActiveForm;
use yii\helpers\Html;

/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuForm */

$form = ActiveForm::begin();

echo $form->errorSummary($model);

$renderFile = match ($model->type) {
    \app\apps\Domain\ValueObject\MenuType::Category->name => 'types/_category',
    \app\apps\Domain\ValueObject\MenuType::PropertyList->name => 'types/_property_list',
    \app\apps\Domain\ValueObject\MenuType::PropertyListItem->name => 'types/_property_list_item',
    \app\apps\Domain\ValueObject\MenuType::Link->name => 'types/_link',
    \app\apps\Domain\ValueObject\MenuType::Brand->name => 'types/_brand',
    \app\apps\Domain\ValueObject\MenuType::BrandItem->name => 'types/_brand_item',
    \app\apps\Domain\ValueObject\MenuType::Group->name => 'types/_group',
    \app\apps\Domain\ValueObject\MenuType::CatalogFilter->name => 'types/_catalog_filter',
    \app\apps\Domain\ValueObject\MenuType::Separator->name => 'types/_separator',
    default => null
};

$hasRenderType = !is_null($renderFile) && $model->typeForm;

?>

    <div class="row">
        <div class="col-sm-12 <?php echo $model->type ? 'hidden' : '' ?>">
            <?= $form->field($model, 'type')->widget(\kartik\select2\Select2::class, [
                'data' => $model->getTypes(),
                'options' => ['placeholder' => 'Выберите тип'],
            ]) ?>
        </div>
    </div>

<?php if ($hasRenderType) { ?>
    <h4>Выбранный тип: <?= $model->getTypes()[$model->type] ?></h4>
    <hr>

    <div class="row">
        <div class="col-sm-12">
            <?= $form->field($model, 'sort')->textInput(['type' => 'number', 'min' => 1]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <?= $form->field($model, 'active')->checkbox(); ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-4">
            <?= $form->field($model, 'icon')->widget(\kartik\file\FileInput::classname(), [
                'options' => [
                    'multiple' => false,
                    'accept' => 'image/*'
                ],
                'pluginOptions' => [
                    'initialPreviewAsData' => true,
                    'initialPreviewShowDelete' => false,
                    'showUpload' => false,
                    'showRemove' => false,
                    'language' => 'ru',
                    'previewFileType' => 'image',
                    'initialPreview' => [
                        $model->icon_preview,
                    ],
                ],
            ]); ?>
        </div>
    </div>

<?php } ?>

<?php

if ($hasRenderType) {
    echo $this->render($renderFile, ['form' => $form, 'model' => $model->typeForm]);
}

?>

    <div class="row">
        <div class="col-sm-6">
            <div class="form-group">
                <div class="text-right">
                    <?= Html::submitButton($model->type ? 'Сохранить' : 'Продолжить', ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <?php if ($hasRenderType && $model->id) { ?>
                    <div class="text-left">
                        <?=
                        Html::a('Удалить',
                            'javascript:void(0);',
                            [
                                'class' => 'btn btn-danger ajax-submit',
                                'title' => 'Удаление коллекции',
                                'data' => [
                                    'pjax' => 0,
                                    'confirm-message' => 'Вы действительно желаете удалить элемент меню?',
                                    'href' => \yii\helpers\Url::to(['delete', 'id' => $model->id]),
                                ]
                            ]);
                        ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

<?php
$form::end();


echo \yii\bootstrap\Modal::class::widget([
    'id' => 'grid-modal',
    'size' => 'modal-lg',
    'header' => '<h3 class="modal-title"></h3>'
]);

echo \kartik\dialog\Dialog::widget();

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
                                    //
                                } 
                            }
                        });
                    }
                });
            } else {
            }
        })
    });
}(window.jQuery)
JS
    , \yii\web\View::POS_END);
