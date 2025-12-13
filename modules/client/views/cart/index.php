<?php

use app\models\Cart;
use yii\bootstrap5\Html;
use yii\bootstrap5\LinkPager;
use yii\web\JqueryAsset;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Корзина';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="cart-index">
    <div class="header-border"></div>

    <div class="d-flex gap-5">

        <div class="cart-content w-75 p-4 border rounded-4 shadow-sm">

            <div class="d-flex justify-content-between align-items-center pb-3">
                <div class="d-flex align-items-end gap-3">
                    <h3 class="order-title text-dark"><?= Html::encode($this->title) ?></h3>
                    <span id="cart-items-count" class="items-count<?= $cart ? '' : ' d-none' ?>">
                        <?= $cart ? $cart->amount : 0 ?> товаров
                    </span>
                </div>

                <!-- <?= Html::a('Очистить корзину', 'delete', ['class' => 'btn cart-btn', 'data-pjax' => 0]) ?> -->
            </div>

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

            <?php else: ?>
                <div class="d-flex justify-content-center align-items-center fs-5 p-4 border rounded-4">
                    Добавьте товары в корзину
                </div>
            <?php endif; ?>

            <?php Pjax::end(); ?>
        </div>

        <div class="cart-buy d-flex flex-column gap-3 align-self-start w-25 h-auto p-4 border rounded-4 shadow-sm">
            <div class="d-flex justify-content-between fs-4 text-dark">
                <span>Итого:</span>
                <span id="cart-sum"><?= $cart ? (int) $cart->sum : '0' ?> ₽</span>
            </div>
            <?= Html::a('Оформить заказ', ['/client/order/create', 'cart_id' => $cart?->id], ['id' => 'btn-create-order', 'class' => 'btn btn-accent d-flex align-items-center justify-content-center w-100 rounded-4 ' . ($cart?->amount ? '' : 'disabled')]) ?>
        </div>
    </div>

</div>
<?php $this->registerJsFile('js/cart.js', ['depends' => JqueryAsset::class]) ?>