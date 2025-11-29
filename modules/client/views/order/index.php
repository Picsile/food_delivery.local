<?php

use app\models\Order;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\modules\client\models\OrderSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заказы';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">

    <div class="header-border"></div>
    
    <h3><?= Html::encode($this->title) ?></h3>

    <?php Pjax::begin([
        'id' => 'catalog-pjax',
        'enablePushState' => false,
    ]); ?>

    <div class="d-flex justify-content-between gap-2">
        <div class="d-flex gap-2">
            <?= $dataProvider->sort->link('created_at', ['class' => 'filter']) ?>
        </div>
        <?= $this->render('_search', ['model' => $searchModel]); ?>
    </div>

    <div class="catalog">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'pager' => [
                'class' => LinkPager::class,
            ],
            'itemOptions' => ['class' => 'item'],
            'itemView' => 'item',
        ]) ?>
    </div>

    <?php Pjax::end(); ?>

</div>
