<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\data\ArrayDataProvider;

/** @var yii\web\View $this */
/** @var app\models\Autos[] $autos */
/** @var app\models\Discounts[] $discounts */

$this->title = 'Опции аренды';
$this->params['breadcrumbs'][] = $this->title;

$autosProvider = new ArrayDataProvider([
    'allModels' => $autos,
    'pagination' => false,
]);

$discountsProvider = new ArrayDataProvider([
    'allModels' => $discounts,
    'pagination' => false,
]);
?>

<div class="site-options">
    <h1><?= Html::encode($this->title) ?></h1>

    <h2>Доступные автомобили</h2>

    <?= GridView::widget([
        'dataProvider' => $autosProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'brand',
            'model',
            [
                'attribute' => 'class',
                'value' => function ($model) {
                    /** @var app\models\Autos $model */
                    return $model->displayClass();
                },
            ],
            [
                'attribute' => 'price_per_day',
                'label' => 'Цена за сутки, ₽',
                'format' => ['decimal', 2],
            ],
        ],
    ]); ?>

    <h2>Скидки</h2>

    <?= GridView::widget([
        'dataProvider' => $discountsProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'user_category',
                'label' => 'Категория пользователя',
                'value' => function ($model) {
                    /** @var app\models\Discounts $model */
                    return $model->user_category ?: '-';
                },
            ],
            [
                'attribute' => 'car_class',
                'label' => 'Класс автомобиля',
                'value' => function ($model) {
                    /** @var app\models\Discounts $model */
                    return $model->car_class ?: '-';
                },
            ],
            [
                'attribute' => 'percent',
                'label' => 'Процент скидки',
                'value' => function ($model) {
                    return $model->percent . '%';
                },
            ],
        ],
    ]); ?>
</div>

