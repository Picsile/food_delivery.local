<?php

namespace app\modules\client\controllers;

use app\models\Cart;
use app\models\CartItem;
use app\models\Order;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\VarDumper;

/**
 * CartController implements the CRUD actions for Cart model.
 */
class CartController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (!Yii::$app->user->identity?->isClient) {
            return $this->redirect('/');
        }

        return true;
    }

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
     * Lists all Cart models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $cart = Cart::findOne(['user_id' => Yii::$app->user->id]);

        $dataProviderItems = new ActiveDataProvider([
            'query' => CartItem::find()
                ->where('cart_item.cart_id = cart.id')
                ->innerJoin('cart', 'cart.user_id = ' . Yii::$app->user->id),
            
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        return $this->render('index', [
            'cart' => $cart,
            'dataProviderItems' => $dataProviderItems,
        ]);
    }

    /**
     * Displays a single Cart model.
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

    // Добавить товар в корзину
    public function actionAdd($product_id)
    {
        $model = Cart::findOne(['user_id' => Yii::$app->user->id]) ?? Cart::create();
        return $this->asJson($model->addItem($product_id));
    }

    // Убрать товар из корзины
    public function actionRemove($product_id)
    {
        $model = Cart::findOne(['user_id' => Yii::$app->user->id]);
        return $this->asJson($model->removeItem($product_id));
    }

    // Удаление товара из корзины
    public function actionDel($product_id)
    {
        $model = Cart::findOne(['user_id' => Yii::$app->user->id]);
        return $this->asJson($model->delItem($product_id));
    }

    // Удаление корзины
    public function actionDelete()
    {
        $model = Cart::findOne(['user_id' => Yii::$app->user->id]);
        return $this->asJson($model->delete());
    }

    public function actionGetCount()
    {
        return $this->asJson(Cart::getCount());
    }

    // Данные корзины (количество и сумма) для обновления на клиенте
    public function actionGetCartData()
    {
        $cart = Cart::findOne(['user_id' => Yii::$app->user->id]);

        return $this->asJson([
            'amount' => $cart?->amount ?? 0,
            'sum' => (int) $cart?->sum ?? 0,
        ]);
    }

    /**
     * Finds the Cart model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Cart the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Cart::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
