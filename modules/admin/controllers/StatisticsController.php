<?php

namespace app\modules\admin\controllers;

use app\models\Order;
use app\models\Rating;
use app\models\User;
use Yii;
use yii\data\ArrayDataProvider;
use yii\web\Controller;

class StatisticsController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (!Yii::$app->user->identity?->isAdmin) {
            return $this->redirect('/');
        }

        return true;
    }

    public function actionIndex()
    {
        // Global Statistics
        $activeOrdersCount = Order::find()
            ->joinWith('status')
            ->where(['NOT IN', 'status.alias', ['Delivered', 'Cancelled']])
            ->count();

        $completedOrdersCount = Order::find()
            ->joinWith('status')
            ->where(['status.alias' => 'Delivered'])
            ->count();

        $totalEarnings = Order::find()
            ->joinWith('status')
            ->where(['status.alias' => 'Delivered'])
            ->sum('sum');

        // Courier Statistics Data Provider
        $couriers = User::find()->where(['role_id' => 4])->all(); // Role 4 is Courier
        $couriersData = [];

        foreach ($couriers as $courier) {
            $courierActive = Order::find()
                ->joinWith(['delivery', 'status'])
                ->where(['delivery.courier_id' => $courier->id])
                ->andWhere(['status.alias' => ['Courier_assigned', 'Delivering']])
                ->count();

            $courierCompleted = Order::find()
                ->joinWith(['delivery', 'status'])
                ->where(['delivery.courier_id' => $courier->id])
                ->andWhere(['status.alias' => 'Delivered'])
                ->count();

            $courierRating = Rating::getCourierAverageRating($courier->id);
            $ratingCount = Rating::getCourierRatingCount($courier->id);

            $couriersData[] = [
                'user' => $courier,
                'active' => $courierActive,
                'completed' => $courierCompleted,
                'rating' => $courierRating,
                'ratingCount' => $ratingCount,
            ];
        }

        $dataProvider = new ArrayDataProvider([
            'allModels' => $couriersData,
            'pagination' => [
                'pageSize' => 6,
            ],
        ]);

        return $this->render('index', [
            'activeOrdersCount' => $activeOrdersCount,
            'completedOrdersCount' => $completedOrdersCount,
            'totalEarnings' => $totalEarnings ?: 0,
            'dataProvider' => $dataProvider,
        ]);
    }
}
