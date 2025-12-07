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
                <div class="order-form d-flex flex-wrap gap-2">

                    <?= Html::a(
                        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-handshake-icon lucide-handshake"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg> Принять',
                        ['change-status', 'id' => $model->id, 'alias' => 'Сollected'],
                        [
                            'class' => 'btn btn-dark btn-change-status btn-accent d-flex justify-content-center align-items-center gap-2 w-25 fs-5 rounded-4',
                            'data-order-id' => $model->id,
                            'data-status-alias' => 'Сollected',
                        ],
                    ) ?>

                    <?= Html::a(
                        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-icon lucide-x"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg> Отменить',
                        ['change-status', 'id' => $model->id, 'alias' => 'Сollected'],
                        [
                            'class' => 'btn btn-outline-danger btn-change-status d-flex justify-content-center align-items-center gap-1 w-25 fs-5 rounded-4',
                            'data-order-id' => $model->id,
                            'data-status-alias' => 'Сollected',
                        ],
                    ) ?>

                </div>

            <?php elseif ($model->status->alias == 'Сollected'): ?>
                <div class="order-form d-flex flex-column">

                    <?php $form = ActiveForm::begin(); ?>

                    <label class="fs-5 text-dark mb-1">Назначить курьера</label>

                    <div class="d-flex flex-wrap gap-2">
                        <?= $form->field($delivery, 'courier_id', ['options' => ['class' => 'mb-0']])->label(false)->dropDownList(User::getCouriers(), ['prompt' => 'Назанчить курьера', 'class' => 'fs-5 rounded-4', 'data-order-id' => $model->id]) ?>

                        <?= Html::submitButton('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-clock-icon lucide-clipboard-clock"><path d="M16 14v2.2l1.6 1"/><path d="M16 4h2a2 2 0 0 1 2 2v.832"/><path d="M8 4H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h2"/><circle cx="16" cy="16" r="6"/><rect x="8" y="2" width="8" height="4" rx="1"/></svg> Назначить', [
                            'class' => 'btn btn-dark btn-appoint btn-appoint-courier btn-accent d-flex justify-content-center align-items-center gap-2 fs-6 rounded-4 px-4',
                            'data-pjax' => 0,
                            'data-order-id' => $model->id
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>