<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Восстановление пароля';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-password-reset">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Для восстановления пароля обратитесь к администратору системы.</p>

    <p>
        <?= Html::a('Вернуться на страницу входа', ['/site/login'], ['class' => 'btn btn-primary']) ?>
    </p>

</div>
