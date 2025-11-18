<?php

/* @var $form \app\apps\Infrastructure\View\Form\Menu\MenuForm */
/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuPropertyListForm */

?>

    <div class="row">
        <div class="col-sm-12">
            <?= $form->field($model, 'parent_id')->widget(\kartik\select2\Select2::class, [
                'data' => $model->getMenuElements(),
                'options' => ['placeholder' => 'Выберите родительский элемент'],
                'disabled' => $model->isEdit,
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
            <?= $form->field($model, 'property_id')->widget(\kartik\select2\Select2::class, [
                'data' => $model->getProperties(),
                'options' => ['placeholder' => 'Выберите свойство'],
                'pluginEvents' => [
                    "change" => 'function(data) {
                        if ($("#checkbox-use_all_items").prop("checked")) {
                            return;
                        } else {
                            $("#list_item_ids").val([]);
                            this.form.submit(); 
                        }
                }',
                ],
                'disabled' => $model->isEdit
            ]) ?>
        </div>

        <div class="col-sm-12">
            <?= $form->field($model, 'use_all_items')->checkbox(['id' => 'checkbox-use_all_items']); ?>
        </div>

        <div class="col-sm-12" <?php echo $model->use_all_items ? 'style="display:none"' : '' ?> id="div-list_item_ids">
            <?= $form->field($model, 'list_item_ids')->widget(\kartik\select2\Select2::class, [
                'data' => $model->getListItems(),
                'options' => ['placeholder' => 'Выберите свойство', 'multiple' => true, 'id' => 'list_item_ids']
            ]) ?>
        </div>
    </div>

<?php $this->registerJs(<<<JS
        $('#checkbox-use_all_items').on('change', function() {
            if ($(this).is(':checked')) {
                $("#div-list_item_ids").hide();
            } else {
                $('#div-list_item_ids').show();
            }
        });
    JS
); ?>