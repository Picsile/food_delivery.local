<?php

use app\models\OrderItem;
use app\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\web\JqueryAsset;
use yii\widgets\Pjax;

\yii\web\YiiAsset::register($this);

/** @var yii\web\View $this */
/** @var app\models\Order $model */

$this->title = 'Заказ №' . $model->id;
// $this->params['breadcrumbs'][] = ['label' => 'Orders', 'url' => ['index']];
// $this->params['breadcrumbs'][] = $this->title;

$OrderItems = OrderItem::find()->where(['order_id' => $model->id])->all();

function renderItems($model, $OrderItems, $commentedProductIds) {
    $resHTML = '';
    foreach ($OrderItems as $item) {
        $isDelivered = $model->status->alias == 'Delivered';
        $alreadyRated = in_array($item->product->id, $commentedProductIds ?? [], true);

        $resHTML .= '<div class="item">'
            . '<div class="item-img rounded-4 mb-2" style="background-image: url(' . "'/img/product/" . $item->product->productImage->photo . "');" . '">' . '</div>'
            . '<div class="item-title"><span>' . Html::encode($item->product->title) . '</span></div>'
            . '<div class="item-cost d-flex gap-2 mb-2"><span>' . $item->amount . 'шт.</span>/<span>' . $item->sum . '₽</span></div>'
            . ($isDelivered && !$alreadyRated
                ? Html::a(
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-up-icon lucide-thumbs-up"><path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/></svg>  
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-down-icon lucide-thumbs-down"><path d="M17 14V2"/><path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z"/></svg> Оценить товар',
                    ['/client/comment/create', 'id' => $model->id, 'alias' => 'Collected', 'product_id' => $item->product->id],
                    [
                        'class' => 'btn btn-dark btn-change-status btn-accent d-flex justify-content-center align-items-center gap-2 w-100 fs-6 rounded-4',
                        'data-order-id' => $model->id,
                        'data-status-alias' => 'Collected',
                    ]
                )
                : ($alreadyRated
                    ? '<div class="btn btn-accent w-100 fs-6 rounded-4 disabled">Оценено</div>'
                    : '')
            )
            . '</div>';
    }
    return $resHTML;
}
?>
<div>
    <div class="header-border"></div>

    <?php Pjax::begin([
        'id' => 'orders-pjax',
    ]); ?>
    <div class="d-flex flex-column gap-5 order-view p-5 border rounded-5 shadow-sm">

        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

            <div class="d-flex flex-wrap align-items-center gap-4">
                <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-move-left-icon lucide-move-left"><path d="M6 8L2 12L6 16"/><path d="M2 12H22"/></svg> Назад', ['index'], ['class' => 'btn-back btn btn-outline-dark d-flex align-items-center gap-4 fs-5 rounded-4 px-3']) ?>

                <h3 class="text-dark"><?= Html::encode($this->title) ?></h3>
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
                <span class="fs-5 text-dark">
                    <svg class="mb-1" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock2-icon lucide-clock-2">
                        <path d="M12 6v6l4-2" />
                        <circle cx="12" cy="12" r="10" />
                    </svg> Заказ создан: </span>
                <span class="fs-5 text-dark"><?= Yii::$app->formatter->asDatetime($model->created_at, 'php:H:i / d.m.Y ') ?></span>
            </div>
        </div>

        <div class="items d-flex gap-4 pb-2">
            <?= renderItems($model, $OrderItems, $commentedProductIds); ?>
        </div>

        <!-- Содержимое -->
        <div class="content d-flex">
            <div class="client-info d-flex flex-column gap-4 w-50 p-5 rounded-5">

                <div class="d-flex gap-3">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-user-round-icon lucide-circle-user-round">
                            <path d="M18 20a6 6 0 0 0-12 0" />
                            <circle cx="12" cy="10" r="4" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                    </div>
                    <div class="mt-2">
                        <h5 class="fs-5 text-black">Клиент</h5>
                        <span class="fs-5"><?= $model->user->surname . ' ' . $model->user->name . ' ' . $model->user->patronymic ?></span>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone-icon lucide-phone">
                            <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" />
                        </svg>
                    </div>
                    <div class="mt-2">
                        <h5 class="fs-5 text-black">Номер телефона</h5>
                        <span class="fs-5"><?= $model->address->address ?></span>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square-text-icon lucide-message-square-text">
                            <path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z" />
                            <path d="M7 11h10" />
                            <path d="M7 15h6" />
                            <path d="M7 7h8" />
                        </svg>
                    </div>
                    <div class="d-flex flex-column gap-3 mt-2">
                        <h5 class="fs-5 text-black">Комментарий к заказу</h5>
                        <div class="fs-5 px-3 py-2 border border-secondary rounded-4"><?= $model->comment ?></div>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet-icon lucide-wallet">
                            <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                        </svg>
                    </div>
                    <div class="d-flex flex-column gap-3 mt-2">
                        <h5 class="fs-5 text-black">Способ оплаты</h5>

                        <?php if ($model->payType->title == 'Наличными при получении'): ?>
                            <div class="d-flex align-items-center gap-2 fs-5 px-3 py-2 border border-secondary rounded-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-coins-icon lucide-coins">
                                    <circle cx="8" cy="8" r="6" />
                                    <path d="M18.09 10.37A6 6 0 1 1 10.34 18" />
                                    <path d="M7 6h1v4" />
                                    <path d="m16.71 13.88.7.71-2.82 2.82" />
                                </svg>
                                <?= $model->payType->title ?>
                            </div>

                        <?php else: ?>
                            <div class="d-flex align-items-center gap-2 fs-5 px-3 py-2 border border-secondary rounded-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-credit-card-icon lucide-credit-card">
                                    <rect width="20" height="14" x="2" y="5" rx="2" />
                                    <line x1="2" x2="22" y1="10" y2="10" />
                                </svg>
                                <?= $model->payType->title ?>
                            </div>

                        <?php endif; ?>
                    </div>
                </div>
            </div>


            <div class="order-info-wrapper d-flex flex-column justify-content-between gap-4 w-50 ">

                <div class="order-info d-flex flex-column gap-4 p-5 pe-0">
                    <div class="d-flex gap-3">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin-icon lucide-map-pin">
                                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <div class="mt-2">
                            <h5 class="fs-5 text-black">Адресс</h5>
                            <span class="fs-5"><?= $model->address->address ?></span>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-stack-icon lucide-square-stack">
                                <path d="M4 10c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h4c1.1 0 2 .9 2 2" />
                                <path d="M10 16c-1.1 0-2-.9-2-2v-4c0-1.1.9-2 2-2h4c1.1 0 2 .9 2 2" />
                                <rect width="8" height="8" x="14" y="14" rx="2" />
                            </svg>
                        </div>
                        <div class="mt-2">
                            <h5 class="fs-5 text-black">Количество товаров</h5>
                            <span class="fs-5"><?= $model->amount . ' шт.' ?></span>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-receipt-russian-ruble-icon lucide-receipt-russian-ruble">
                                <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                <path d="M8 15h5" />
                                <path d="M8 11h5a2 2 0 1 0 0-4h-3v10" />
                            </svg>
                        </div>
                        <div class="mt-2">
                            <h5 class="fs-5 text-black">Сумма</h5>
                            <span class="fs-5"><?= $model->sum . ' ₽' ?></span>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-contrast-icon lucide-contrast">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 18a6 6 0 0 0 0-12v12z" />
                            </svg>
                        </div>
                        <div class="mt-2">
                            <h5 class="fs-5 text-black">Статус заказа</h5>
                            <span class="fs-5"><?= $model->status->title ?></span>
                        </div>
                    </div>
                </div>

                <!-- Смена статуса -->
                <div class="btn-wrapper ps-5">

                    <?php if ($model->status->alias == 'New'): ?>
                        <div class="order-form d-flex gap-2 w-100">

                            <?= Html::a(
                                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-handshake-icon lucide-handshake"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg> Принять',
                                ['change-status', 'id' => $model->id, 'alias' => 'Collected'],
                                [
                                    'class' => 'btn btn-dark btn-change-status btn-accent d-flex justify-content-center align-items-center gap-2 w-100 fs-5 rounded-4',
                                    'data-order-id' => $model->id,
                                    'data-status-alias' => 'Collected',
                                ],
                            ) ?>

                            <?= Html::a(
                                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-icon lucide-x"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg> Отменить',
                                ['change-status', 'id' => $model->id, 'alias' => 'Collected'],
                                [
                                    'class' => 'btn btn-outline-danger btn-change-status d-flex justify-content-center align-items-center gap-1 w-100 fs-5 rounded-4',
                                    'data-order-id' => $model->id,
                                    'data-status-alias' => 'Collected',
                                ],
                            ) ?>

                        </div>

                    <?php elseif ($model->status->alias == 'Collected'): ?>
                        <div class="order-form d-flex flex-column">

                            <?php $form = ActiveForm::begin(); ?>

                            <label class="fs-5 text-dark mb-1">Назначить курьера</label>

                            <div class="d-flex gap-2">
                                <?= $form->field($delivery, 'courier_id', ['options' => ['class' => 'mb-0 w-100']])->label(false)->dropDownList(User::getCouriers(), ['prompt' => 'Назанчить курьера', 'class' => 'fs-5 rounded-4', 'data-order-id' => $model->id]) ?>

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
    </div>
    <?php Pjax::end(); ?>

</div>