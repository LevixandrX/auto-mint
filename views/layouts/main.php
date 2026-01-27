<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);
$this->registerJsFile('@web/js/site.js', ['depends' => [\yii\web\JqueryAsset::class]]);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
<?php
    /* PKGH { */
    $isAdmin = !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();
    /* } PKGH */
    
    NavBar::begin([
        'brandLabel' => Html::img('@web/images/logo.png', ['class' => 'align-middle logo', 'alt' => 'logo']) . "<span class='name ms-3 lobster'>" . Yii::$app->name . "</span>",
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-expand-md navbar-dark bg-success fixed-top']
    ]);
    
    /* PKGH { */
    $navItems = [['label' => 'Главная', 'url' => ['/site/index']],
    ['label' => 'Опции', 'url' => ['/site/options']]];
    
    if (Yii::$app->user->isGuest) {
        $navItems = array_merge($navItems, [
            ['label' => 'Войти', 'url' => ['/site/login']],
            ['label' => 'Регистрация', 'url' => ['/user/create']],
        ]);
    } elseif ($isAdmin) {
        $navItems = array_merge($navItems, [
            ['label'=> 'Панель администратора','url'=> ['/admin']],
            '<li class="nav-item">'
            . Html::beginForm(['/site/logout'])
            . Html::submitButton(
                'Выйти (' . Yii::$app->user->identity->username . ')',
                ['class' => 'nav-link btn btn-link logout']
            )
            . Html::endForm()
            . '</li>',
        ]);
    } else {
        $navItems = array_merge($navItems, [
            ['label' => 'Мои заявки', 'url' => ['/orders/index']],
            ['label' => 'Мой профиль', 'url' => ['/user/profile']],
            '<li class="nav-item">'
            . Html::beginForm(['/site/logout'])
            . Html::submitButton(
                'Выйти (' . Yii::$app->user->identity->username . ')',
                ['class' => 'nav-link btn btn-link logout']
            )
            . Html::endForm()
            . '</li>',
        ]);
    }
    /* } PKGH */
    
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav'],
        'items' => $navItems,
    ]);
    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto py-3 bg-light">
    <div class="container">
        <div class="row text-muted">
            <div class="col-md-6 text-center text-md-start">&copy;<?= Html::encode(Yii::$app->name)?> <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-end">
                <?= Html::a(Html::img('@web/images/vk.svg', ['alt' => 'VK', 'class' => 'social-net']), '#', ['title' => 'ВКонтакте']) ?>
                <?= Html::a(Html::img('@web/images/ok.svg', ['alt' => 'OK', 'class' => 'social-net']), '#', ['title' => 'Одноклассники']) ?>
            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>