<?php

namespace app\controllers;

use Yii;
use yii\helpers\Html;

/**
 * AdminController для панели администратора
 */
class AdminController extends AdminAccessController
{
    /**
     * Главная страница панели администратора
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }
}
