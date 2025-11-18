<?php

/* @var $form \app\apps\Infrastructure\View\Form\Menu\MenuForm */
/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuBrandForm */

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
            <?= $form->field($model, 'use_all_brands')->checkbox(['id' => 'checkbox-use_all_brands']); ?>
        </div>

        <div class="col-sm-12" <?php echo $model->use_all_brands ? 'style="display:none"' : '' ?> id="div-brand_item_ids">
            <?= $form->field($model, 'brand_item_ids')->widget(\kartik\select2\Select2::class, [
                'data' => $model->getBrands(),
                'options' => ['placeholder' => 'Выберите бренд', 'multiple' => true, 'id' => 'brand_item_ids'],
            ]) ?>
        </div>
    </div>

<?php $this->registerJs(<<<JS
        $('#checkbox-use_all_brands').on('change', function() {
            if ($(this).is(':checked')) {
                $("#div-brand_item_ids").hide();
            } else {
                $('#div-brand_item_ids').show();
            }
        });
    JS
); ?>