<?php

namespace app\controllers;

use app\models\Orders;
use app\models\OrdersSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use Yii;

/**
 * OrdersController implements the CRUD actions for Orders model.
 */
class OrdersController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'only' => ['index', 'view', 'create', 'update', 'delete', 'cancel'],
                    'rules' => [
                        [
                            'allow' => true,
                            'roles' => ['@'],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                        'cancel' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Orders models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new OrdersSearch();

        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Orders model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Orders model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Orders();
        $model->status = Orders::STATUS_SOZDANA;

        if (!\Yii::$app->user->isGuest) {
            $model->user_id = \Yii::$app->user->id;
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // Цены рассчитываются автоматически в beforeSave
                if ($model->save()) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Orders model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Cancels an existing Orders model (for regular users).
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionCancel($id)
    {
        $model = $this->findModel($id);

        // Можно отменить только заявку со статусом "Создана"
        $statusLower = mb_strtolower($model->status);
        if ($statusLower != 'создана') {
            Yii::$app->session->setFlash('error', 'Можно отменить только заявку со статусом "Создана"');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $model->status = Orders::STATUS_OTMENENA;
        $model->save();

        return $this->redirect(['index']);
    }

    /**
     * Deletes an existing Orders model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Orders model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Orders the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Orders::findOne(['id' => $id])) !== null) {
            if (!Yii::$app->user->isGuest && !Yii::$app->user->identity->isAdmin()) {
                if ($model->user_id != Yii::$app->user->identity->id) {
                    throw new ForbiddenHttpException();
                }
            }

            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionCalculatePrice()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $autoId = \Yii::$app->request->get('auto_id');
        $days = (int) \Yii::$app->request->get('days', 0);
        $userId = \Yii::$app->request->get('user_id');

        if (!$autoId || $days < 1) {
            return ['success' => false];
        }

        $auto = \app\models\Autos::findOne($autoId);
        if (!$auto) {
            return ['success' => false];
        }

        $basePrice = $auto->price_per_day;
        $dailyPrice = $basePrice;
        $discountPercent = 0;

        // если передан user_id - ищется скидка
        if ($userId && $user = \app\models\User::findOne($userId)) {
            $discount = \app\models\Discounts::find()
                ->where([
                    'or',
                    ['user_category' => $user->category],
                    ['car_class' => $auto->class],
                    ['and', ['user_category' => $user->category], ['car_class' => $auto->class]]
                ])
                ->orderBy(['percent' => SORT_DESC])
                ->one();

            if ($discount) {
                $discountPercent = $discount->percent;
                $dailyPrice = $basePrice * (1 - $discountPercent / 100);
            }
        }

        $total = $dailyPrice * $days;

        return [
            'success' => true,
            'base_price' => (float) $basePrice,
            'daily_price' => (float) $dailyPrice,
            'total_price' => (float) $total,
            'has_discount' => $discountPercent > 0
        ];
    }
}
