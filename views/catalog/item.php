<?php

use yii\bootstrap5\Html;

$isFeatured = isset($featuredProductIds) && in_array($model->id, $featuredProductIds);
?>
<div class="w-100">

    <div class="item-img" style="background-image: url('/assets/img/product/<?= $model->productImage->photo ?>');">
        <?php if (Yii::$app->user->identity?->isClient): ?>

            <?php if ($isFeatured): ?>
                <!-- Товар в избранном -->
                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-icon lucide-heart"><path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"/></svg>', ['/client/featured/delete', 'product_id' => $model->id], ['class' => 'btn btn-featured featured-active', 'data-pjax' => 0]) ?>

            <?php else: ?>
                <!-- Товар не добавлен в избранное -->
                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart-icon lucide-heart">
                    <path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                </svg>', ['/client/featured/add', 'product_id' => $model->id], ['class' => 'btn btn-featured', 'data-pjax' => 0]) ?>

            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="item-title">
        <span><?= $model->title ?></span>
    </div>
    <div class="item-description">
        <span>
            <?= $model->description ?>
        </span>
    </div>
    <div class="item-cost">
        <span><?= $model->cost ?> ₽</span>

        <?php if (Yii::$app->user->identity?->isClient): ?>
            <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>', ['/client/cart/add', 'product_id' => $model->id], ['class' => 'btn btn-accent btn-add-item', 'data-pjax' => 0]) ?>
        <?php endif; ?>
    </div>
</div>