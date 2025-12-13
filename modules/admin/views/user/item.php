<?php

use yii\bootstrap5\Html;
?>
<div class="user-item d-flex justify-content-between gap-3 px-4 py-3 border rounded-4 shadow-sm my-3">

    <div class="avatar">
        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-contact-icon lucide-contact">
            <path d="M16 2v2" />
            <path d="M7 22v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
            <path d="M8 2v2" />
            <circle cx="12" cy="11" r="3" />
            <rect x="3" y="4" width="18" height="18" rx="2" />
        </svg>
    </div>

    <div class="d-flex justify-content-between w-100">

        <div class="d-flex flex-column gap-2">
            <div>
                <h5 class="fs-5 text-black">ФИО</h5>
                <span class="fs-6"><?= $model->name . ' ' . $model->surname . ' ' . ($model->patronymic ? $model->patronymic : '') ?></span>
            </div>

            <div class="mt-2">
                <h5 class="fs-5 text-black">Роль</h5>
                <span class="fs-6"><?= $model->role->title ?></span>
            </div>
        </div>

        <div>
            <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye-icon lucide-eye"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>', ['view', 'id' => $model->id], ['class' => 'btn btn-view p-1']) ?>
        </div>
    </div>
</div>