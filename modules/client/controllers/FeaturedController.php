<?php

namespace app\modules\client\controllers;

use app\models\FeaturedProducts;
use app\modules\client\models\FeaturedProductsSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * FeaturedController implements the CRUD actions for FeaturedProducts model.
 */
class FeaturedController extends Controller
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
     * Lists all FeaturedProducts models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new FeaturedProductsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    // Добавить товар в избранное
    public function actionAdd($product_id)
    {
        $model = new FeaturedProducts();

        $model->product_id = $product_id;
        $model->user_id = Yii::$app->user->id;
        return $this->asJson($model->save());
    }

    // Удалить товар из избранного 
    public function actionDelete($product_id)
    {
        $model = FeaturedProducts::findOne(['product_id' => $product_id, 'user_id' => Yii::$app->user->id]);
        return $this->asJson($model->delete());
    }

    /**
     * Finds the FeaturedProducts model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return FeaturedProducts the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = FeaturedProducts::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
