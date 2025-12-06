<?php

namespace app\modules\admin\controllers;

use app\models\Delivery;
use app\models\Order;
use app\models\Status;
use app\modules\admin\models\OrderSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\VarDumper;

/**
 * OrderController implements the CRUD actions for Order model.
 */
class OrderController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Order models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        $delivery = new Delivery();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'delivery' => $delivery,
        ]);
    }

    /**
     * Displays a single Order model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $delivery = new Delivery();

        return $this->render('view', [
            'model' => $this->findModel($id),
            'delivery' => $delivery,
        ]);
    }

    // Смена статуса заказа
    public function actionChangeStatus()
    {
        if (Yii::$app->request->isPost) {
            
            $model = $this->findModel(Yii::$app->request->post('id'));

            $model->status_id = Status::getStatusByAlias(Yii::$app->request->post('alias'));
            return $this->asJson($model->save());
        }
        return $this->asJson(false);
    }

    // Назначить курьера
    public function actionAppointCourier()
    {
        if (Yii::$app->request->isPost) {

            $delivery = new Delivery();
            if ($delivery->load(Yii::$app->request->post())) {

                if ($delivery->save()) {
                    $model = $this->findModel($delivery->order_id);

                    $model->status_id = Status::getStatusByAlias('Courier_assigned');
                    return $this->asJson($model->save());
                }
            }
        }
        return $this->asJson(false);
    }

    /**
     * Finds the Order model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Order the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Order::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
