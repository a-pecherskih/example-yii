<?php

/* @var $form \app\apps\Infrastructure\View\Form\Menu\MenuForm */
/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuLinkForm */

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
        <?= $form->field($model, 'name')->textInput([
            'maxLength' => true,
            'id' => 'name-input'
        ]) ?>
    </div>

    <div class="col-sm-12">
        <?= $form->field($model, 'link')->textInput([
            'maxLength' => true,
            'id' => 'link-input'
        ]) ?>
    </div>
</div>