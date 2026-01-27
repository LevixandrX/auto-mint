<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Reports $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Reports', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="reports-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Удалить?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Заявка',
                'value' => $model->order && $model->order->auto
                    ? '#' . $model->order_id . ' — ' . $model->order->auto->brand . ' ' . $model->order->auto->model . ' (' . $model->order->auto->year . ')'
                    : $model->order_id,
            ],
            'report_text:ntext',
            [
                'attribute' => 'image_path',
                'format' => 'raw',
                'value' => function($model) {
                    if ($model->image_path) {
                        return Html::img($model->image_path, ['class' => 'img-thumbnail', 'style' => 'max-width: 400px; max-height: 400px;']);
                    }
                    return 'Изображение не загружено';
                }
            ],
        ],
    ]) ?>

</div>
