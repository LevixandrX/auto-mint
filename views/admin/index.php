<?php

use yii\helpers\Html;
use Yii;

/** @var yii\web\View $this */

$this->title = 'Панель администратора';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admin-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="row mt-4">
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Автомобили</h5>
                    <p class="card-text">Управление автомобилями: добавление, редактирование, удаление.</p>
                    <?= Html::a('Перейти', ['/autos/index'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Заявки</h5>
                    <p class="card-text">Просмотр и управление заявками на аренду автомобилей.</p>
                    <?= Html::a('Перейти', ['/orders/index'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Скидки</h5>
                    <p class="card-text">Настройка скидок для категорий пользователей и классов автомобилей.</p>
                    <?= Html::a('Перейти', ['/discounts/index'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Отчеты</h5>
                    <p class="card-text">Просмотр отчетов о состоянии автомобилей после аренды.</p>
                    <?= Html::a('Перейти', ['/reports/index'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
    </div>

</div>
