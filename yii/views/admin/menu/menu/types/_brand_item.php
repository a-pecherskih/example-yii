<?php

/* @var $form \app\apps\Infrastructure\View\Form\Menu\MenuForm */
/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuBrandItemForm */

?>

<div class="row">
    <div class="col-sm-12">
        <?= $form->field($model, 'parent_id')->widget(\kartik\select2\Select2::class, [
            'data' => $model->getMenuElements(),
            'options' => ['placeholder' => 'Выберите родительский элемент'],
            'disabled' => $model->isEdit
        ]) ?>
    </div>

    <div class="col-sm-12">
        <?= $form->field($model, 'category_id')->widget(\kartik\select2\Select2::class, [
            'data' => $model->getCategories(),
            'options' => ['placeholder' => 'Выберите категорию'],
            'disabled' => $model->isEdit
        ]) ?>
    </div>

    <div class="col-sm-12">
        <?= $form->field($model, 'brand_id')->widget(\kartik\select2\Select2::class, [
            'data' => $model->getBrands(),
            'options' => ['placeholder' => 'Выберите бренд'],
        ]) ?>
    </div>
</div>