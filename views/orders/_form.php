<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap5\ActiveForm;
use yii\widgets\MaskedInput;
use app\models\User;
use app\models\Autos;

/** @var yii\web\View $this */
/** @var app\models\Orders $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="orders-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php if ($model->isNewRecord && !\Yii::$app->user->isGuest): ?>
        <?= $form->field($model, 'user_id')->hiddenInput()->label(false) ?>
    <?php else: ?>
        <?= $form->field($model, 'user_id')->dropDownList(
            ArrayHelper::map(User::find()->all(), 'id', function ($user) {
                        return $user->full_name . ' (' . $user->username . ')';
                    }),
            ['prompt' => 'Выберите пользователя', 'id' => 'orders-user_id']
        ) ?>
    <?php endif; ?>

    <?= $form->field($model, 'auto_id')->dropDownList(
        ArrayHelper::map(Autos::find()->all(), 'id', function ($auto) {
        return $auto->brand . ' ' . $auto->model . ' (' . $auto->year . ')';
    }),
        ['prompt' => 'Выберите автомобиль', 'id' => 'orders-auto_id']
    ) ?>

    <?= $form->field($model, 'start_date')->widget(MaskedInput::class, [
        'mask' => '99.99.9999',
    ]) ?>

    <?= $form->field($model, 'days')->textInput([
        'type' => 'number',
        'min' => 1,
        'max' => 30,
        'id' => 'orders-days'
    ]) ?>

    <div class="form-group">
        <label class="form-label">Цена за сутки</label>
        <div id="daily-price-display">
            - руб.
        </div>
        <?= $form->field($model, 'daily_price')->hiddenInput(['id' => 'orders-daily_price'])->label(false) ?>
    </div>

    <?= $form->field($model, 'total_price')->textInput([
        'readonly' => true,
        'id' => 'orders-total_price'
    ]) ?>

    <?php if (!$model->isNewRecord && \Yii::$app->user->identity->isAdmin()): ?>
        <?= $form->field($model, 'status')->dropDownList(\app\models\Orders::optsStatus(), ['prompt' => '']) ?>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Отправить заявку', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
/* PKGH { */
$this->registerJs(<<<JS
$(document).ready(function() {
    var autoSelect   = $('#orders-auto_id');
    var daysInput    = $('#orders-days');
    var userSelect   = $('#orders-user_id');  // может быть скрытым или видимым

    function updatePrice() {
        var autoId = autoSelect.val();
        var days   = daysInput.val();
        var userId = userSelect.length ? userSelect.val() : null;

        // если обязательные поля не заполнены - очистка
        if (!autoId || !days || days < 1) {
            $('#daily-price-display').html('- руб.');
            $('#orders-daily_price').val('');
            $('#orders-total_price').val('');
            return;
        }

        $.ajax({
            url: '/orders/calculate-price',
            type: 'GET',
            data: {
                auto_id: autoId,
                days:    days,
                user_id: userId || ''   // если пользователь скрыт - передаётся пустая строка
            },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    var display = data.daily_price.toFixed(2) + ' руб.';
                    if (data.has_discount) {
                        display += ' <span style="color:red; text-decoration:line-through; margin-left:12px;">' 
                                 + data.base_price.toFixed(2) + ' руб.</span>';
                    }
                    $('#daily-price-display').html(display);
                    
                    $('#orders-daily_price').val(data.daily_price);
                    $('#orders-total_price').val(data.total_price);
                } else {
                    $('#daily-price-display').html('Ошибка расчёта');
                }
            },
            error: function() {
                $('#daily-price-display').html('Ошибка сервера');
            }
        });
    }

    // события
    autoSelect.on('change', updatePrice);
    daysInput.on('input change', updatePrice);
    if (userSelect.length) {
        userSelect.on('change', updatePrice);
    }

    updatePrice();
});
JS
    ,
    \yii\web\View::POS_END
);
/* } PKGH */
?>