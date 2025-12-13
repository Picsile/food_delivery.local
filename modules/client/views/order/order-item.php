<?php

use yii\bootstrap5\Html;
?>
<div>
    <?= $model->product->title . '->' ?>
    <?= $model->order->status->alias == 'Delivered' && !in_array($model->product->id, $commentedProductIds)
        ? Html::a('Оценить товар', ['/client/comment/create', 'product_id' => $model->product->id], ['class' => 'btn btn-primary'])
        : '' ?>
</div>