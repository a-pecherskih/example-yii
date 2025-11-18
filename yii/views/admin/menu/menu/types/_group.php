<?php

/* @var $form \app\apps\Infrastructure\View\Form\Menu\MenuForm */
/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuGroupForm */

?>

<div class="row">
    <div class="col-sm-12">
        <?= $form->field($model, 'parent_id')->widget(\kartik\select2\Select2::class, [
            'data' => $model->getMenuElements(),
            'options' => ['placeholder' => 'Выберите родительский элемент'],
        ]) ?>
    </div>

    <div class="col-sm-12">
        <?= $form->field($model, 'name')->textInput([
            'maxLength' => true,
            'id' => 'name-input'
        ]) ?>
    </div>
</div>