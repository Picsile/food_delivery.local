<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

\yii\web\YiiAsset::register($this);

/** @var yii\web\View $this */
/** @var app\models\Product $model */

$this->title = $model->title;
?>
<div>
    <div class="header-border"></div>

    <div class="product-view d-flex justify-content-between gap-5 w-100 p-5 border rounded-5 shadow-sm">

        <div class="photo rounded-4" style="background-image: url('/img/product/<?= $model->productImage->photo ?>');">

            <div class="cost d-flex flex-row gap-2 px-4 py-2 border rounded-4 shadow-sm">
                <span><?= $model->cost ?></span>
                <span>₽</span>
            </div>
        </div>

        <div class="d-flex gap-5">

            <div class="d-flex flex-column justify-content-between">

                <div class="d-flex flex-column gap-4 w-100">
                    <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-move-left-icon lucide-move-left"><path d="M6 8L2 12L6 16"/><path d="M2 12H22"/></svg> Назад', ['index'], ['class' => 'btn-back btn d-flex align-items-center gap-4 fs-6 rounded-4 px-3']) ?>

                    <div class="d-flex flex-column gap-2">
                        <div class="fs-2 text-black">
                            <?= $model->title ?>
                        </div>

                        <div class="fs-5">
                            <?= $model->description ?>
                        </div>
                    </div>
                </div>

                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg> Заказать', ['/client/cart/add', 'product_id' => $model->id], ['class' => 'btn btn-accent btn-add-item d-flex justify-content-center align-items-center gap-2 fs-5 py-3 rounded-4', 'data-pjax' => 0]) ?>
            </div>

            <div class="border-start"></div>

            <!-- Белки жиры и тд -->
            <div class="d-flex flex-column gap-5 h-100">
                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($model->proteins / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $model->proteins ?>
                        </div>
                    </div>
                    <span>Белки</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($model->fats / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $model->fats ?>
                        </div>
                    </div>
                    <span>Жиры</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($model->carbohydrates / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $model->carbohydrates ?>
                        </div>
                    </div>
                    <span>Углеводы</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                'category_id',
                'title',
                'description:ntext',
                'cost',
                'energy',
                'proteins',
                'fats',
                'carbohydrates',
                'weight',
                'shelf_life_in_days',
                'amount',
            ],
        ]) ?> -->