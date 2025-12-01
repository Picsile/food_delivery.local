<?php

use yii\bootstrap5\Html;
?>
<div>
    <?= $model->product->title . '->' ?>
    <?= $model->status->alais == 'Finish' ? Html::a('Оценить товар', ['/client/comment/create', 'product_id' => $model->product->id], ['class' => 'btn btn-primary']) : '' ?>
</div>