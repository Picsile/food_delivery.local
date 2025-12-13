<?php

use yii\bootstrap5\Html;

$isFeatured = isset($featuredProductIds) && in_array($model->id, $featuredProductIds);
$likes = $model->likesCount;
$dislikes = $model->dislikesCount;
?>
<div class="catalog-item flex-1 w-100">

    <div class="position-relative img-wrapper">
        <?= Html::a('', ['/catalog/view', 'id' => $model->id], [
            'class' => 'item-img position-relative w-100 rounded-4',
            'style' => "background-image: url('/img/product/{$model->productImage->photo}');",
            'title' => 'Посмотреть товар',
            'data-pjax' => 0
        ]) ?>

        <div class="position-absolute top-0 end-0 p-2" style="z-index: 10;">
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
    </div>

    <div class="d-flex align-items-center justify-content-between gap-3 mb-1">

        <div class="item-title text-dark">
            <?= Html::a(Html::encode($model->title), ['/catalog/view', 'id' => $model->id], [
                'class' => 'text-dark text-decoration-none',
                'title' => 'Посмотреть товар',
                'data-pjax' => 0
            ]) ?>
        </div>

        <?php if ($likes || $dislikes): ?>
        <div class="d-flex gap-2">

                <div class="d-flex align-items-center gap-1 text-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-up-icon lucide-thumbs-up">
                    <path d="M7 10v12" />
                    <path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
                </svg>
                    <?= $likes ?>
            </div>

                <div class="d-flex align-items-center gap-1 text-danger">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-down-icon lucide-thumbs-down">
                    <path d="M17 14V2" />
                    <path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z" />
                </svg>
                    <?= $dislikes ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="item-description mb-2">
        <span>
            <?= $model->description ?>
        </span>
    </div>

    <div class="item-cost">
        <span><?= substr($model->cost, 0, strpos($model->cost, '.')) ?> ₽</span>
    </div>

    <?php if (Yii::$app->user->identity?->isClient): ?>
        <div>
            <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg> Заказать', ['/client/cart/add', 'product_id' => $model->id], ['class' => 'btn btn-accent btn-add-item d-flex justify-content-center align-items-center gap-2 rounded-4', 'data-pjax' => 0]) ?>
        </div>
    <?php endif; ?>
</div>