<?php

namespace app\modules\courier\controllers;

use app\models\Delivery;
use app\models\Order;
use app\models\Rating;
use app\models\Status;
use app\models\User;
use Yii;
use yii\web\Controller;

class StatisticsController extends Controller
{
    public function actionIndex()
    {
        $courierId = Yii::$app->user->id;
        $user = User::findOne($courierId);

        // Active orders (assigned or delivering)
        $activeOrdersCount = Order::find()
            ->joinWith(['delivery', 'status'])
            ->where(['delivery.courier_id' => $courierId])
            ->andWhere(['status.alias' => ['Courier_assigned', 'Delivering']])
            ->count();

        // Completed orders (delivered)
        $completedOrdersCount = Order::find()
            ->joinWith(['delivery', 'status'])
            ->where(['delivery.courier_id' => $courierId])
            ->andWhere(['status.alias' => 'Delivered'])
            ->count();

        // Ratings
        $averageRating = Rating::getCourierAverageRating($courierId);
        $ratingCount = Rating::getCourierRatingCount($courierId);

        return $this->render('index', [
            'user' => $user,
            'activeOrdersCount' => $activeOrdersCount,
            'completedOrdersCount' => $completedOrdersCount,
            'averageRating' => $averageRating,
            'ratingCount' => $ratingCount,
        ]);
    }
}
