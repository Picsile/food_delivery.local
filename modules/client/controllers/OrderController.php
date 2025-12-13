<?php

namespace app\modules\client\controllers;

use app\models\Cart;
use app\models\Order;
use app\models\OrderItem;
use app\models\Comment;
use app\models\ProductSearch;
use app\models\Rating;
use app\models\Status;
use app\modules\client\models\OrderSearch;
use Yii;
use yii\data\ActiveDataProvider;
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

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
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
        $dataOrderItemsProvider = new ActiveDataProvider([
            'query' => OrderItem::find()->where(['order_id' => $id]),

            'pagination' => [
                'pageSize' => 4
            ],
        ]);

        $commentedProductIds = Yii::$app->user->id ? Comment::getCommentedProducts(Yii::$app->user->id) : [];

        return $this->render('view', [
            'model' => $this->findModel($id),
            'dataOrderItemsProvider' => $dataOrderItemsProvider,
            'commentedProductIds' => $commentedProductIds,
        ]);
    }

    // Создание заказа
    public function actionCreate($cart_id)
    {
        $cart = Cart::findOne($cart_id);

        if ($cart->user_id != Yii::$app->user->id) {
            return $this->redirect('/');
        }

        $model = new Order();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                Yii::debug($model->add_address);

                if ($model->add_address) {
                    $model->scenario = Order::SCENARIO_NEW_ADDRESS;
                } else {
                    $model->scenario = Order::SCENARIO_SELECT_ADDRESS;
                }

                if ($model->validate()) {
                    $model->createOrder($cart_id);
                    Yii::$app->session->setFlash('success', 'Заказ успешно создан!');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
            'cart' => $cart,
        ]);
    }

    // Отмена заказа в статусе "Новый"
    public function actionCancel($order_id)
    {
        $model = $this->findModel($order_id);

        if ($model->status->alias == 'New') {
            $model->status_id = Status::getStatusByAlias('Client_Cancel');
            $model->save(false);
            Yii::$app->session->setFlash('success', 'Вы отменили заказ');
        }

        $this->redirect('index');
    }

    // Оценка курьера
    public function actionRateCourier()
    {
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            
            // Ищем существующую оценку или создаем новую
            $rating = null;
            if (isset($post['Rating']['order_id'])) {
                $rating = Rating::findOne([
                    'order_id' => $post['Rating']['order_id'],
                    'user_id' => Yii::$app->user->id
                ]);
            }
            
            if (!$rating) {
                $rating = new Rating();
            }

            if ($rating->load($post)) {
                // Находим заказ для получения курьера
                $order = Order::findOne($rating->order_id);
                if ($order && $order->delivery) {
                    $rating->courier_id = $order->delivery->courier_id;
                    $rating->user_id = Yii::$app->user->id;

                    if ($rating->save()) {
                        return $this->asJson(['success' => true]);
                    } else {
                        return $this->asJson([
                            'success' => false,
                            'message' => 'Ошибка сохранения',
                            'errors' => $rating->errors
                        ]);
                    }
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
