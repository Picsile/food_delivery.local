<?php

use yii\bootstrap5\Html;
?>
<div class="cart-item d-flex gap-3 pt-3 pb-2">
    <div class="preview rounded-4" style="background-image: url('/img/product/<?= $model->product->productImage->photo ?>');">
    </div>

    <div class="d-flex gap-3">
        <div class="content d-flex flex-column gap-2">
            <span class="title text-dark"><?= $model->product->title ?></span>
            <span class="description"><?= $model->product->description ?></span>

            <div>
                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-icon lucide-trash"><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>', ['del', 'product_id' => $model->product_id], ['class' => 'btn btn-delete p-0 mt-2', 'data-pjax' => 0]) ?>
            </div>
        </div>

        <div class="control d-flex align-items-start gap-3">

            <div class="d-flex align-items-center gap-5">

                <div class="d-flex align-items-center gap-2">

                    <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus-icon lucide-minus"><path d="M5 12h14"/></svg>', ['remove', 'product_id' => $model->product_id], ['class' => 'btn btn-remove d-flex align-items-center justify-content-center', 'data-pjax' => 0]) ?>

                    <div class="amount">
                        <?= $model->amount ?>
                    </div>

                    <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>', ['add', 'product_id' => $model->product_id], ['class' => 'btn btn-add d-flex align-items-center justify-content-center', 'data-pjax' => 0]) ?>
                </div>
                <div class="cost d-flex align-items-center gap-1">
                    <span class="mb-1 me-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet-icon lucide-wallet"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
                    </span>
                    <span><?= substr($model->sum, 0, strpos($model->sum, '.')); ?></span>
                    <span> ₽</span>
                </div>
            </div>
        </div>
    </div>
</div>