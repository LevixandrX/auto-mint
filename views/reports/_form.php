<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Reports $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="reports-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'order_id')->hiddenInput()->label(false) ?>

    <?= $form->field($model, 'report_text')->textarea(['rows' => 6]) ?>

    <div class="mb-3">
        <label class="form-label">Изображение авто (только .webp, необязательно)</label>
        <input type="file" name="imageFile" accept=".webp" id="imageFile" class="form-control">
        <?php if ($model->image_path): ?>
            <div class="mt-2">
                <?= Html::img($model->image_path, ['class' => 'img-thumbnail', 'style' => 'max-width: 150px;']) ?>
            </div>
        <?php endif; ?>
        <div id="preview" class="mt-2" style="display: none;">
            <img id="previewImg" class="img-thumbnail" style="max-width: 150px;">
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>
    
    <script>
    document.getElementById('imageFile').onchange = function(e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('preview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }
    </script>

    <?php ActiveForm::end(); ?>

</div>
