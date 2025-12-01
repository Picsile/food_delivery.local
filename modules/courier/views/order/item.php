<?php

use yii\bootstrap5\Html;
?>

<div class="order-item d-flex border rounded-5 my-3 shadow-sm">

    <div class="products-prewiew ratio ratio-1x1 h-100 rounded-4">

        <svg class="p-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package-icon lucide-package">
            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
            <path d="M12 22V12" />
            <polyline points="3.29 7 12 12 20.71 7" />
            <path d="m7.5 4.27 9 5.15" />
        </svg>

    </div>

    <div class="info d-flex flex-column gap-3 w-100">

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
            <?= Html::a('Просмотреть <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-redo-icon lucide-redo"><path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7"/></svg>', ['view', 'id' => $model->id], ['class' => 'btn btn-dark d-flex align-items-center gap-4 rounded-pill fs-6 px-3']) ?>
        </div>

        <div class="d-flex flex-column gap-1">
            <h5 class="fs-5 text-black">Адресс</h5>
            <span class="fs-5"><?= $model->address->address ?></span>
        </div>

        <div class="d-flex flex-column gap-1">
            <h5 class="fs-5 text-black">Номер телефона</h5>
            <span class="fs-5"><?= $model->phone ?></span>
        </div>
    </div>
</div>