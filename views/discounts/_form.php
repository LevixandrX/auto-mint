<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Discounts $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="discounts-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_category')->dropDownList([ 'студент' => 'Студент', 'пенсионер' => 'Пенсионер', 'турист' => 'Турист', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'car_class')->dropDownList([ 'эконом' => 'Эконом', 'стандарт' => 'Стандарт', 'люкс' => 'Люкс', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'percent')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
