<?php

use app\models\Cart;
use yii\bootstrap5\Html;
use yii\bootstrap5\LinkPager;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\web\JqueryAsset;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Корзина';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cart-index">

    <h3><?= Html::encode($this->title) ?></h3>

    <?php Pjax::begin([
        'id' => 'cart-pjax',
        'enablePushState' => false,
    ]); ?>


    <?php if (Cart::getCount()): ?>
        <?= ListView::widget([
            'dataProvider' => $dataProviderItems,
            'itemOptions' => ['class' => 'item'],
            'itemView' => 'item',
            'pager' => [
                'class' => LinkPager::class
            ],
        ])  ?>

        <?= Html::a('Очистить корзину', 'delete', ['class' => 'text-decoration-none btn cart-btn', 'data-pjax' => 0]) ?>
        <?= Html::a('Сделать заказ', '/client/order/create', ['class' => 'text-decoration-none btn cart-btn', 'data-pjax' => 0]) ?>

    <?php else: ?>
        <div>
            Добавьте товары в корзину
        </div>
    <?php endif; ?>



    <?php Pjax::end(); ?>

</div>
<?php $this->registerJsFile('js/cart.js', ['depends' => JqueryAsset::class]) ?>