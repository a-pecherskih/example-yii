<?php

use kartik\form\ActiveForm;
use yii\helpers\Html;

/* @var $model \app\apps\Infrastructure\View\Form\Blog\BlogCategoryForm */

$form = ActiveForm::begin();

echo $form->errorSummary($model);

?>
    <div class="row">
        <div class="col-sm-6">

            <?= $form->field($model, 'name')->textInput([
                'maxLength' => true,
                'id' => 'name-input'
            ]) ?>

            <?= $form->field($model, 'slug', [
                'addon' => [
                    'append' => [
                        'content' => \yii\helpers\Html::button(
                            '<i class="fa fa-plus"></i>',
                            [
                                'class' => 'btn btn-primary',
                                'id' => 'button-slug',
                            ]),
                        'asButton' => true]
                ]
            ])->textInput([
                'maxLength' => true,
                'id' => 'slug-input'
            ]) ?>

            <?= $form->field($model, 'is_active')->checkbox(); ?>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <div class="text-left">
                    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>

<?php
$form::end();

$script = <<< JS
        $('body')
            .on('click', '#button-slug', function () {
                sluggable($('#name-input'), $('#slug-input'), 'slug')
            });
JS;
$this->registerJs($script);
