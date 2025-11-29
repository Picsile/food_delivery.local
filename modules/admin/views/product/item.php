<?php

use yii\bootstrap5\Html;
?>
<div class="d-flex flex-row w-100">
    <div class="item-img" style="background-image: url('/assets/img/product/<?= $model->productImage->photo ?>');">
    </div>
    <div class="item-content">
        <div class="item-text">
            <div class="item-title">
                <span><?= $model->title ?></span>
            </div>
            <div class="item-cost">
                <span><?= $model->cost ?> руб</span>
            </div>
        </div>
        <div class="item-btns h-100">
            <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye-icon lucide-eye"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg> Просмотр', ['view', 'id' => $model->id], ['class' => 'btn  btn-stroke d-flex align-items-center gap-2 py-2']) ?>
        </div>
    </div>
</div>