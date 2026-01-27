<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Autos $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="autos-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'brand')->dropDownList(\app\models\Autos::optsBrand(), ['prompt' => '']) ?>

    <?= $form->field($model, 'model')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'class')->dropDownList(\app\models\Autos::optsClass(), ['prompt' => '']) ?>

    <?= $form->field($model, 'year')->textInput(['type' => 'number', 'min' => 1900, 'max' => 2026]) ?>

    <?= $form->field($model, 'price_per_day')->textInput(['type' => 'number', 'step' => '1', 'min' => 0]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
