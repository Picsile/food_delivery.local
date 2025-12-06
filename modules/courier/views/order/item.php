<?php

use app\models\OrderItem;
use app\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$OrderItems = OrderItem::find()->where(['order_id' => $model->id])->all();
?>

<div class="order-item d-flex border rounded-5 my-3 shadow-sm">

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
            <?php if ($model->status->alias == 'Courier_assigned'): ?>

                <div class="order-form d-flex flex-wrap gap-2">

                    <?= Html::a(
                        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-send-to-back-icon lucide-send-to-back"><rect x="14" y="14" width="8" height="8" rx="2"/><rect x="2" y="2" width="8" height="8" rx="2"/><path d="M7 14v1a2 2 0 0 0 2 2h1"/><path d="M14 7h1a2 2 0 0 1 2 2v1"/></svg> Забрал заказ',
                        ['change-status', 'id' => $model->id, 'alias' => 'Delivering'],
                        [
                            'class' => 'btn btn-dark btn-change-status btn-accent d-flex justify-content-center align-items-center gap-2 w-25 fs-5 rounded-4',
                            'data-order-id' => $model->id,
                            'data-status-alias' => 'Delivering',
                        ],
                    ) ?>
                </div>

            <?php elseif ($model->status->alias == 'Delivering'): ?>

                <div class="order-form d-flex flex-wrap gap-2">

                    <?= Html::a(
                        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package-check-icon lucide-package-check"><path d="m16 16 2 2 4-4"/><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/></svg> Заказ доставлен',
                        ['change-status', 'id' => $model->id, 'alias' => 'Delivered'],
                        [
                            'class' => 'btn btn-dark btn-change-status btn-accent d-flex justify-content-center align-items-center gap-2 w-25 fs-5 rounded-4',
                            'data-order-id' => $model->id,
                            'data-status-alias' => 'Delivered',
                        ],
                    ) ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>