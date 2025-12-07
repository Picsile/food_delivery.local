<?php

use app\models\OrderItem;
use app\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$OrderItems = OrderItem::find()->where(['order_id' => $model->id])->all();
?>

<div class="order-item d-flex border rounded-5 my-3 shadow-sm <?= $model->status->alias == 'Delivered' ? 'opacity-75' : '' ?>">

    <?php if (count($OrderItems) > 1): ?>

        <div id="carouselExampleControls" class="order-carousel w-25 rounded-4 carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner h-100">
                <?= renderImgPreview($OrderItems) ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Предыдущий</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Следующий</span>
            </button>
        </div>

    <?php else: ?>
        <div class="products-prewiew w-25 rounded-4" style="background-image: url('/img/product/<?= $OrderItems[0]->product->productImage->photo ?>');">
        </div>
    <?php endif; ?>

    <div class="info d-flex flex-column justify-content-between gap-5 w-100">

        <div class="d-flex flex-column gap-3">
            <div class="header d-flex justify-content-between align-items-start gap-2">

                <div class="title d-flex flex-wrap gap-4 align-items-center">

                    <h4 class="fs-4 text-black">Заказ №<?= $model->id ?></h4>

                    <span class="d-flex gap-1 align-items-center">
                        <span class="fs-5 text-dark mb-1"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock2-icon lucide-clock-2">
                                <path d="M12 6v6l4-2" />
                                <circle cx="12" cy="12" r="10" />
                            </svg></span>
                        <span class="fs-5 text-dark"><?= Yii::$app->formatter->asDatetime($model->created_at, 'php:H:i') ?></span>
                    </span>
                </div>
                <?= Html::a('Просмотреть <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-redo-icon lucide-redo"><path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7"/></svg>', ['view', 'id' => $model->id], ['class' => 'btn btn-dark btn-view d-flex align-items-center gap-4 rounded-4 fs-6 px-3 py-2']) ?>
            </div>

            <div class="d-flex flex-column gap-1">
                <h5 class="fs-5 text-black">Адресс</h5>
                <span class="fs-5"><?= $model->address->address ?></span>
            </div>

            <div class="d-flex flex-column gap-1">
                <h5 class="fs-5 text-black">Номер телефона</h5>
                <span class="fs-5"><?= $model->phone ?></span>
            </div>

            <div class="d-flex flex-column gap-1">
                <h5 class="fs-5 text-black">Статус</h5>
                <span class="fs-5"><?= $model->status->title ?></span>
            </div>
        </div>

        <!-- Смена статуса -->
        <div class="w-100">

            <?php if ($model->status->alias == 'New'): ?>

                <?= $model->status->alias == 'New'
                    ? Html::a('Отменить', ['cancel', 'order_id' => $model->id], ['class' => 'btn btn-change-status btn-outline-dark d-flex justify-content-center align-items-center gap-2 w-25 fs-5 rounded-4'])
                    : '' ?>
            <?php endif; ?>
        </div>
    </div>
</div>