<?php

use app\models\Orders;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use Yii;

/** @var yii\web\View $this */
/** @var app\models\OrdersSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заявки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="orders-index">

    <h1><?= Yii::$app->user->identity->isAdmin() ? "Заявки" : "Мои заявки" ?></h1>

    <p>
        <?php 
            if (!Yii::$app->user->identity->isAdmin()){
                echo Html::a('Создать заявку', ['create'], ['class' => 'btn btn-success']);
            }            
        ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?php 
    $columns = [
        ['class' => 'yii\grid\SerialColumn'],
        'id',
    ];

    if (Yii::$app->user->identity->isAdmin()) {
        $columns[] = [
            'attribute' => 'user_id',
            'label' => 'Пользователь',
            'value' => function ($model) {
                /** @var app\models\Orders $model */
                return $model->user ? $model->user->full_name . ' (' . $model->user->username . ')' : $model->user_id;
            },
        ];
    }

    $columns[] = [
        'attribute' => 'auto_id',
        'label' => 'Автомобиль',
        'value' => function ($model) {
            /** @var app\models\Orders $model */
            return $model->auto
                ? $model->auto->brand . ' ' . $model->auto->model . ' (' . $model->auto->year . ')'
                : $model->auto_id;
        },
    ];
    $columns[] = 'start_date';
    $columns[] = 'days';
    $columns[] = 'daily_price';
    $columns[] = 'total_price';
    $columns[] = [
        'attribute' => 'status',
        'format' => 'raw',
        'value' => function($model) {
            $statusText = Orders::optsStatus()[$model->status] ?? $model->status;
            if (!Yii::$app->user->identity->isAdmin() && mb_strtolower($model->status) == 'создана') {
                return $statusText . ' ' . Html::a('Отменить', ['cancel', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => ['confirm' => 'Отменить заявку?', 'method' => 'post'],
                ]);
            }
            return $statusText;
        }
    ];
    $columns[] = [
        'class' => ActionColumn::className(),
        'urlCreator' => function ($action, Orders $model, $key, $index, $column) {
            return Url::toRoute([$action, 'id' => $model->id]);
        },
        'template' => Yii::$app->user->identity->isAdmin() ? '{view} {update}' : '{view}',
    ];
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => $columns,
    ]); ?>

</div>
