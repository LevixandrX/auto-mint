<?php

namespace app\controllers;

use app\models\Reports;
use app\models\ReportsSearch;
use app\models\Orders;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use Yii;

/**
 * ReportsController implements the CRUD actions for Reports model.
 */
class ReportsController extends Controller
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
                    'only' => ['index', 'view', 'create', 'update', 'delete'],
                    'rules' => [
                        [
                            'actions' => ['index'],
                            'allow' => true,
                            'roles' => ['@'],
                            'matchCallback' => function () {
                                return !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();
                            },
                        ],
                        [
                            'actions' => ['view', 'create', 'update', 'delete'],
                            'allow' => true,
                            'roles' => ['@'],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Reports models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ReportsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Reports model.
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
     * Creates a new Reports model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Reports();
        
        // Получаем order_id из GET параметра
        $orderId = Yii::$app->request->get('order_id');
        
        if ($orderId) {
            $order = Orders::findOne($orderId);
            if (!$order) {
                throw new NotFoundHttpException('Заявка не найдена.');
            }
            
            // Проверяем, что заявка принадлежит текущему пользователю (если не админ)
            if (!Yii::$app->user->isGuest && !Yii::$app->user->identity->isAdmin()) {
                if ($order->user_id != Yii::$app->user->id) {
                    throw new ForbiddenHttpException('У вас нет прав для создания отчета по этой заявке.');
                }
            }
            
            // Проверяем статус заявки
            if (mb_strtolower($order->status) != 'завершена') {
                Yii::$app->session->setFlash('error', 'Отчет можно создать только для заявки со статусом "Завершена".');
                return $this->redirect(['/orders/view', 'id' => $orderId]);
            }
            
            // Проверяем, не создан ли уже отчет для этой заявки
            $existingReport = Reports::findOne(['order_id' => $orderId]);
            if ($existingReport) {
                Yii::$app->session->setFlash('error', 'Отчет для этой заявки уже создан.');
                return $this->redirect(['/orders/view', 'id' => $orderId]);
            }
            
            $model->order_id = $orderId;
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $uploadedFile = \yii\web\UploadedFile::getInstanceByName('imageFile');
                if ($uploadedFile && $uploadedFile->extension == 'webp') {
                    $fileName = 'report_' . $model->order_id . '_' . time() . '.webp';
                    $uploadPath = Yii::getAlias('@webroot/uploads/reports/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }
                    if ($uploadedFile->saveAs($uploadPath . $fileName)) {
                        $model->image_path = '/uploads/reports/' . $fileName;
                    }
                }
                
                if ($model->save()) {
                    return $this->redirect(['/orders/view', 'id' => $model->order_id]);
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
     * Updates an existing Reports model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $uploadedFile = \yii\web\UploadedFile::getInstanceByName('imageFile');
                if ($uploadedFile && $uploadedFile->extension == 'webp') {
                    if ($model->image_path && file_exists(Yii::getAlias('@webroot' . $model->image_path))) {
                        @unlink(Yii::getAlias('@webroot' . $model->image_path));
                    }
                    
                    $fileName = 'report_' . $model->order_id . '_' . time() . '.webp';
                    $uploadPath = Yii::getAlias('@webroot/uploads/reports/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }
                    if ($uploadedFile->saveAs($uploadPath . $fileName)) {
                        $model->image_path = '/uploads/reports/' . $fileName;
                    }
                }
                
                if ($model->save()) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }    
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Reports model.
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
     * Finds the Reports model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Reports the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Reports::findOne(['id' => $id])) !== null) {
            // Доступ: администратор или владелец заявки
            if (Yii::$app->user->isGuest) {
                throw new ForbiddenHttpException('Требуется авторизация.');
            }

            $user = Yii::$app->user->identity;
            if (!$user->isAdmin()) {
                $order = $model->order;
                if (!$order || $order->user_id != $user->id) {
                    throw new ForbiddenHttpException('У вас нет прав для доступа к этому отчету.');
                }
            }

            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
