<?php

use yii\bootstrap5\Html;

$isFeatured = isset($featuredProductIds) && in_array($model->id, $featuredProductIds);
?>
<div class="catalog-item flex-1 w-100">

    <div class="item-img position-relative w-100 rounded-4" style="background-image: url('/img/product/<?= $model->productImage->photo ?>');">
        <?php if (Yii::$app->user->identity?->isClient): ?>

            <?php if ($isFeatured): ?>
                <!-- Товар в избранном -->
                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-icon lucide-heart"><path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"/></svg>', ['/client/featured/delete', 'product_id' => $model->id], ['class' => 'btn btn-featured featured-active d-flex justify-content-center align-items-center p-1', 'data-pjax' => 0]) ?>

            <?php else: ?>
                <!-- Товар не добавлен в избранное -->
                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-icon lucide-heart">
                    <path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                </svg>', ['/client/featured/add', 'product_id' => $model->id], ['class' => 'btn btn-featured d-flex justify-content-center align-items-center p-1', 'data-pjax' => 0]) ?>

            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="item-title text-dark">
        <span><?= $model->title ?></span>
    </div>

    <div class="item-description">
        <span>
            <?= $model->description ?>
        </span>
    </div>

    <div class="item-cost">
        <span><?= $model->cost ?> ₽</span>
    </div>

    <?php if (Yii::$app->user->identity?->isClient): ?>
        <div>
            <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg> Заказать', ['/client/cart/add', 'product_id' => $model->id], ['class' => 'btn btn-accent btn-add-item d-flex justify-content-center align-items-center gap-2 rounded-4', 'data-pjax' => 0]) ?>
        </div>
    <?php endif; ?>
</div>