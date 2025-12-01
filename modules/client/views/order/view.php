<?php

use app\models\Comment;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var app\models\Order $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$commentedProductIds = Comment::getCommentedProducts(Yii::$app->user->id);
?>
<div class="order-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'user_id',
            'address_id',
            'comment:ntext',
            'phone',
            'amount',
            'sum',
            [
                'attribute' => 'status_id',
                'value' => $model->status->title,
            ],
            'created_at',
        ],
    ]) ?>

    <?= ListView::widget([
        'dataProvider' => $dataOrderItemsProvider,
        'pager' => [
            'class' => LinkPager::class,
        ],
        'itemOptions' => ['class' => 'item'],
        'itemView' => 'order-item',
        'viewParams' => [
            'commentedProductIds' => $commentedProductIds,
        ],
    ]) ?>

</div>