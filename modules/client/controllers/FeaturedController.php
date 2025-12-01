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
                    'class' => VerbFilter::className(),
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

    /**
     * Displays a single FeaturedProducts model.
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

    // Добавить товар в избранное
    public function actionAdd($product_id)
    {
        $model = new FeaturedProducts();

        $model->product_id = $product_id;
        $model->user_id = Yii::$app->user->id;
        return $this->asJson($model->save());
    }

    // Удалить товар из избранного
    public function actionDel($product_id)
    {
        $model = FeaturedProducts::findOne(['product_id' => $product_id, 'user_id' => Yii::$app->user->id]);
        return $this->asJson($model->delete());
    }

    /**
     * Deletes an existing FeaturedProducts model.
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
