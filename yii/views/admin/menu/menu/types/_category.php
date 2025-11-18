<?php

/* @var $form \app\apps\Infrastructure\View\Form\Menu\MenuForm */
/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuCategoryForm */

?>

<div class="row">
    <div class="col-sm-12">
        <?= $form->field($model, 'category_id')->widget(\kartik\select2\Select2::class, [
            'data' => $model->getCategories(),
            'options' => ['placeholder' => 'Выберите категорию'],
            'disabled' => $model->isEdit
        ]) ?>
    </div>

    <div class="col-sm-12">
        <?= $form->field($model, 'all_name')->textInput([
            'maxLength' => true,
            'id' => 'all_name-input'
        ]) ?>
    </div>

    <div class="col-sm-12">
        <?= $form->field($model, 'all_link')->textInput([
            'maxLength' => true,
            'id' => 'all_link-input'
        ]) ?>
    </div>
</div>