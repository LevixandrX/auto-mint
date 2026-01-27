<?php

use app\models\Reports;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ReportsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Отчёты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reports-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'order_id',
                'label' => 'Заявка',
                'value' => function ($model) {
                    /** @var app\models\Reports $model */
                    if ($model->order && $model->order->auto) {
                        $auto = $model->order->auto;
                        return '#' . $model->order_id . ' — ' . $auto->brand . ' ' . $auto->model . ' (' . $auto->year . ')';
                    }
                    return $model->order_id;
                },
            ],
            'report_text:ntext',
            [
                'attribute' => 'image_path',
                'format' => 'raw',
                'value' => function($model) {
                    if ($model->image_path) {
                        return Html::img($model->image_path, ['class' => 'img-thumbnail', 'style' => 'max-width: 100px; max-height: 100px;']);
                    }
                    return '-';
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Reports $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
