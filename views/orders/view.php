<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Orders $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="orders-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php
        $isAdmin = !\Yii::$app->user->isGuest && \Yii::$app->user->identity->isAdmin();
        if ($isAdmin): ?>
            <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Удалить?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php else: ?>
            <?php if (mb_strtolower($model->status) == 'создана'): ?>
                <?= Html::a('Отменить заявку', ['cancel', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Отменить заявку?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
            <?php if (mb_strtolower($model->status) == 'завершена'): ?>
                <?php
                $existingReport = \app\models\Reports::findOne(['order_id' => $model->id]);
                if (!$existingReport): ?>
                    <?= Html::a('Создать отчет', ['/reports/create', 'order_id' => $model->id], ['class' => 'btn btn-success']) ?>
                <?php else: ?>
                    <?= Html::a('Просмотреть отчет', ['/reports/view', 'id' => $existingReport->id], ['class' => 'btn btn-info']) ?>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Пользователь',
                'value' => $model->user ? $model->user->full_name . ' (' . $model->user->username . ')' : $model->user_id,
            ],
            [
                'label' => 'Автомобиль',
                'value' => $model->auto
                    ? $model->auto->brand . ' ' . $model->auto->model . ' (' . $model->auto->year . ')'
                    : $model->auto_id,
            ],
            'start_date',
            'days',
            'daily_price',
            'total_price',
            'status',
        ],
    ]) ?>

</div>
