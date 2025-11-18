<?php

/* @var $form \app\apps\Infrastructure\View\Form\Menu\MenuForm */
/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuCatalogFilterForm */

?>

<div class="row">
    <div class="col-sm-12">
        <?= $form->field($model, 'parent_id')->widget(\kartik\select2\Select2::class, [
            'data' => $model->getMenuElements(),
            'options' => ['placeholder' => 'Выберите родительский элемент'],
        ]) ?>
    </div>

    <div class="col-sm-12">
        <?= $form->field($model, 'filter_id')->widget(\kartik\select2\Select2::class, [
            'data' => $model->getCatalogFilters(),
            'options' => ['placeholder' => 'Выберите фильтр'],
        ]) ?>
    </div>

    <div class="col-sm-12">
        <?= $form->field($model, 'name')->textInput([
            'maxLength' => true,
            'id' => 'name-input'
        ]) ?>
    </div>

    <div class="col-sm-4">
        <?= $form->field($model, 'image')->widget(\kartik\file\FileInput::classname(), [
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
                    $model->image_preview,
                ],
            ],
        ]); ?>
    </div>
</div>