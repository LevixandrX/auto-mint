<?php
use yii\helpers\Html;
use yii\bootstrap5\Carousel;

/** @var yii\web\View $this */

$this->title = Html::encode(Yii::$app->name);

// Функция для генерации адаптивного picture тега
$pictureTag = function($brand) {
    $basePath = Yii::getAlias('@web/uploads/' . $brand);
    return '<picture>
        <source media="(min-width: 1400px)" srcset="' . $basePath . '-xxl.webp">
        <source media="(min-width: 1200px)" srcset="' . $basePath . '-xl.webp">
        <source media="(min-width: 992px)" srcset="' . $basePath . '-lg.webp">
        <source media="(min-width: 768px)" srcset="' . $basePath . '-md.webp">
        <source media="(min-width: 576px)" srcset="' . $basePath . '-sm.webp">
        <img src="' . $basePath . '-xs.webp" class="d-block w-100" alt="' . ucfirst($brand) . '">
    </picture>';
};

?>
<div class="site-index">
    <div class="hero-section mb-5">
        <?= Carousel::widget([
            'options' => [
                'id' => 'mainCarousel',
                'data' => [
                    'bs-ride' => 'carousel',
                    'bs-interval' => '3000'
                ]
            ],
            'crossfade' => true, // Плавная смена слайдов
            'items' => [
                ['content' => $pictureTag('bmw')],
                ['content' => $pictureTag('toyota')],
                ['content' => $pictureTag('mercedez')],
                ['content' => $pictureTag('lada')],
            ],
            'showIndicators' => true,
        ]) ?>
    </div>

    <div class="welcome-section text-center mb-5">
        <h1 class="display-5 lobster mb-3">Добро пожаловать в АвтоМята!</h1>
        <p class="lead">Аренда автомобилей с комфортом и выгодой</p>
    </div>

    <div class="features-section mb-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center p-4 shadow-lg h-100 rounded-4">
                    <h3>Широкий выбор</h3>
                    <p>Автомобили различных классов: от эконом до люкс</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center p-4 shadow-lg h-100 rounded-4">
                    <h3>Выгодные цены</h3>
                    <p>Специальные скидки для студентов, пенсионеров и туристов</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center p-4 shadow-lg h-100 rounded-4">
                    <h3>Быстрое оформление</h3>
                    <p>Онлайн-бронирование за несколько минут</p>
                </div>
            </div>
        </div>
    </div>

    <div class="cta-section text-center mb-5">
        <h2 class="mb-4">Готовы начать?</h2>
        <?php if (Yii::$app->user->isGuest): ?>
            <?= Html::a('Зарегистрироваться', ['/user/create'], ['class' => 'btn btn-success btn-lg me-2']) ?>
            <?= Html::a('Войти', ['/site/login'], ['class' => 'btn btn-outline-success btn-lg']) ?>
        <?php else: ?>
            <?= Html::a('Создать заявку', ['/orders/create'], ['class' => 'btn btn-success btn-lg']) ?>
        <?php endif; ?>
    </div>
</div>
