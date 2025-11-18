<?php

/* @var $form \app\apps\Infrastructure\View\Form\Menu\MenuForm */
/* @var $model \app\apps\Infrastructure\View\Form\Menu\MenuPropertyListItemForm */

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
                'disabled' => $model->isEdit,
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
                'disabled' => $model->isEdit,
            ]) ?>
        </div>

        <div class="col-sm-12" id="div-list_item_ids">
            <?= $form->field($model, 'property_list_item_id')->widget(\kartik\select2\Select2::class, [
                'data' => $model->getListItems(),
                'options' => ['placeholder' => 'Выберите свойство', 'id' => 'list_item_ids'],
                'disabled' => $model->isEdit,
            ]) ?>
        </div>

        <div class="col-sm-3">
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