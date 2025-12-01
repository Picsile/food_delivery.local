<?php

use app\models\Order;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заказы';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">
    <div class="header-border"></div>

    <h3 class=""><?= Html::encode($this->title) ?></h3>

    <?php Pjax::begin(); ?>

    <div class="orders">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemOptions' => ['class' => 'item'],
            'itemView' => 'item',
        ]) ?>
    </div>

    <?php Pjax::end(); ?>

</div>