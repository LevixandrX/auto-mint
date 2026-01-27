<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Discounts $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="discounts-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_category')->dropDownList(\app\models\Discounts::optsUserCategory(), ['prompt' => 'Выберите категорию (необязательно)']) ?>

    <?= $form->field($model, 'car_class')->dropDownList(\app\models\Discounts::optsCarClass(), ['prompt' => 'Выберите класс (необязательно)']) ?>

    <?= $form->field($model, 'percent')->textInput(['type' => 'number', 'min' => 0, 'max' => 100]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
