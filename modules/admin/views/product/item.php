<?php

use yii\bootstrap5\Html;
?>
<div class="product-item d-flex gap-3 p-3 border rounded-4 my-3 shadow-sm">

    <div class="preview h-100 rounded-3" style="background-image: url('/img/product/<?= $model->productImage->photo ?>');">
    </div>

    <div class="d-flex justify-content-between w-100">

        <div class="d-flex flex-column gap-2">
            <div class="title fs-5 text-dark">
                <span><?= $model->title ?></span>
            </div>
            <div class="description">
                <span><?= $model->description ?></span>
            </div>
            <div>
                <span>На складе • <?= $model->amount ?> шт</span>
            </div>
            <div class="cost">
                <span><?= $model->cost ?> ₽</span>
            </div>
        </div>

        <div>
            <div class="d-flex gap-1 align-items-center">
                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye-icon lucide-eye"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>', ['view', 'id' => $model->id], ['class' => 'btn btn-view p-1']) ?>

                <!-- <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger',
                        ]) ?> -->

                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-icon lucide-trash"><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>', ['delete', 'id' => $model->id], ['class' => 'btn btn-delete p-1', 'data-method' => 'post']) ?>
            </div>
        </div>
    </div>
</div>