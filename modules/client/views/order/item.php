<?php

use yii\bootstrap5\Html;
?>
<div class="card mb-3">
    <div class="card-body d-flex justify-content-between">
        <div class="d-flex">
            Заказ №<?= $model->id ?>
            <div><?= Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'text-decoration-none cart-btn']) ?></div>
        </div>
        <div class="d-flex gap-3">
            <div>
                <?= $model->status->alias == 'New'
                    ? Html::a('Отменить', ['cancel', 'order_id' => $model->id], ['class' => 'text-decoration-none cart-btn'])
                    : '' ?>
            </div>
        </div>
    </div>