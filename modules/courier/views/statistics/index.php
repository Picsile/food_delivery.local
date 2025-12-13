<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $user */
/** @var int $activeOrdersCount */
/** @var int $completedOrdersCount */
/** @var float $averageRating */
/** @var int $ratingCount */

$this->title = 'Статистика';
?>
<div class="statistics-index">
    <div class="header-border"></div>

    <h2 class="text-dark pb-3"><?= Html::encode($this->title) ?></h2>

    <div class="card shadow-sm border rounded-5 p-4">
        <div class="card-body p-4">

            <!-- Profile Section -->
            <div class="d-flex align-items-start mb-5">
                <div class="flex-shrink-0">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user text-secondary">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h3 class="mb-2 fw-bold fs-4 text-dark"><?= Html::encode($user->surname . ' ' . $user->name . ' ' . $user->patronymic) ?></h3>
                    <p class="text-muted mb-3">Логин: <?= Html::encode($user->login) ?></p>

                    <div class="d-flex flex-wrap gap-3 text-muted">
                        <div class="d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            <span class="fs-6"><?= Html::encode($user->phone) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <span class="fs-6"><?= Html::encode($user->email) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="mb-5">
                <h4 class="mb-3 fs-5 fw-bold">Заказы</h4>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4 d-flex align-items-center gap-3">
                            <div class="text-primary bg-white rounded-circle p-3 shadow-sm d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package-icon lucide-package">
                                    <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                    <path d="M12 22V12" />
                                    <polyline points="3.29 7 12 12 20.71 7" />
                                    <path d="m7.5 4.27 9 5.15" />
                                </svg>
                            </div>
                            <div>
                                <div class="fs-5 text-dark">Активные</div>
                                <div class="text-dark fs-5"><?= $activeOrdersCount ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4 d-flex align-items-center gap-3">
                            <div class="text-success bg-white rounded-circle p-3 shadow-sm d-flex align-items-center justify-content-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package-check-icon lucide-package-check">
                                    <path d="m16 16 2 2 4-4" />
                                    <path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14" />
                                    <path d="m7.5 4.27 9 5.15" />
                                    <polyline points="3.29 7 12 12 20.71 7" />
                                    <line x1="12" x2="12" y1="22" y2="12" />
                                </svg>
                            </div>
                            <div>
                                <div class="fs-5 text-dark">Выполненные</div>
                                <div class="text-dark fs-5"><?= $completedOrdersCount ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rating Section -->
            <div>
                <h4 class="mb-3 fs-5 fw-bold">Рейтинг</h4>
                <div class="d-flex align-items-center gap-4 fs-5">
                    <div>
                        <span class="">Рейтинг:</span> <span class="fw-bold" style="color: var(--accent);"><?= $averageRating ?></span>
                    </div>
                    <div>
                        <span class="">Количество оценок:</span> <span class="fw-bold text-dark"><?= $ratingCount ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>