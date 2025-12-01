<?php

namespace app\modules\client\controllers;

use app\models\Comment;
use app\models\Product;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * CommentController implements the CRUD actions for Comment model.
 */
class CommentController extends Controller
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

    
    // Оставить отзыв на продукт после заказа
    public function actionCreate($product_id)
    {
        $product = Product::findOne(['id' => $product_id]);
        $model = new Comment();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->product_id = $product_id;
                $model->user_id = Yii::$app->user->id;

                if ($model->save()) {
                    return $this->redirect(['/client/product/view', 'id' => $model->id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'product' => $product,
            'model' => $model,
        ]);
    }

    // Удаление комментария
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Comment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Comment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Comment::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
