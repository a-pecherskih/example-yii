<?php

use kartik\form\ActiveForm;
use yii\helpers\Html;

/* @var $model \app\apps\Infrastructure\View\Form\Blog\BlogForm */

$form = ActiveForm::begin();

echo $form->errorSummary($model);

?>
    <div class="row">
        <div class="col-sm-6">
            <?= $form->field($model, 'name')->textInput([
                'maxLength' => true,
                'id' => 'name-input'
            ]) ?>
        </div>
        <div class="col-sm-6">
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
        </div>

        <div class="col-md-8">
            <?= $form->field($model, 'categories')->widget(\kartik\select2\Select2::class, [
                'data' => $model->getCategoriesList(),
                'options' => ['placeholder' => 'Категории (рубрики)...', 'multiple' => true],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>

            <?= $form->field($model, 'tags')->widget(\kartik\select2\Select2::class, [
                'data' => $model->getTagsList(),
                'options' => ['placeholder' => 'Теги...', 'multiple' => true],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]) ?>

            <?= $form->field($model, 'preview_text')->widget(\dosamigos\tinymce\TinyMce::class, [
                'options' => ['rows' => 6],
                'language' => 'ru',
                'clientOptions' => [
                    'license_key' => 'gpl',
                    'plugins' => [
                        'link', 'advlist', 'autolink', 'lists', 'charmap', 'preview', 'anchor',
                        'searchreplace', 'visualblocks', 'code', 'fullscreen',
                        'insertdatetime', 'media', 'table',
//                        'paste', 'contextmenu', 'print',
                    ],
                    'toolbar' => "undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
                    'relative_urls' => false,
                ]
            ]); ?>

            <?= $form->field($model, 'detail_text')->widget(\dosamigos\tinymce\TinyMce::class, [
                'options' => ['rows' => 30],
                'language' => 'ru',
                'clientOptions' => [
                    'license_key' => 'gpl',
                    'plugins' => [
                        'link', 'advlist', 'autolink', 'lists', 'charmap', 'preview', 'anchor',
                        'searchreplace', 'visualblocks', 'code', 'fullscreen',
                        'insertdatetime', 'media', 'table',
//                        'paste', 'image', 'contextmenu', 'print',
                    ],
                    'toolbar' => "undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",

                    'relative_urls' => false,

                    'image_title' => true,
                    'automatic_uploads' => true,
                    'file_picker_types' => 'image',
                    'images_upload_url' => \yii\helpers\Url::to(['blog/upload']),
                    'file_picker_callback' => new \yii\web\JsExpression('filePickerCallback'),
                ]
            ]); ?>

            <?= $form->field($model, 'is_active')->checkbox(); ?>

            <?= $form->field($model, 'is_archive')->checkbox(); ?>

            <?= $form->field($model, 'is_event')->checkbox(); ?>

            <?= $form->field($model, 'event_from')->widget(\kartik\date\DatePicker::class, [
                'options' => ['placeholder' => 'Дата начала события'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd'
                ]
            ]);
            ?>

            <?= $form->field($model, 'event_to')->widget(\kartik\date\DatePicker::class, [
                'options' => ['placeholder' => 'Дата окончания события'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd'
                ]
            ]);
            ?>

            <?= $form->field($model, 'created_at')->widget(\kartik\widgets\DateTimePicker::class, [
                'options' => [
                    'placeholder' => 'Дата создания',
                    'value' => date('Y-m-d')
                ],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd hh:ii:ss'
                ],
            ]);
            ?>

            <?= $form->field($model, 'sort')->textInput(['type' => 'number', 'min' => 1]) ?>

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


$this->registerJs(<<<js
    function filePickerCallback(cb, value, meta) {
        
        var input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
    
        input.onchange = function () {
            var file = this.files[0];
            
            var reader = new FileReader();
            reader.onload = function () {
                var id = 'blobid' + (new Date()).getTime();
                var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                var base64 = reader.result.split(',')[1];
                var blobInfo = blobCache.create(id, file, base64);
                blobCache.add(blobInfo);
                cb(blobInfo.blobUri(), { title: file.name });
            };
            reader.readAsDataURL(file);
        };
            
        input.click();
    }
js
);
