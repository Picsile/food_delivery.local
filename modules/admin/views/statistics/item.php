<?php

use yii\helpers\Html;

/** @var array $model */
/** @var app\models\User $user */

$user = $model['user'];
?>
<div class="col">
    <div class="card shadow-sm border rounded-5 border-0 h-100">
        <div class="card-body p-4">
            <div class="d-flex align-items-start mb-4">
                <div class="flex-shrink-0">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user text-secondary">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark"><?= Html::encode($user->surname . ' ' . $user->name) ?></h5>
                            <div class="text-muted small d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                                <?= Html::encode($user->phone) ?>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="d-flex align-items-center gap-1 justify-content-end">
                                <span class="fw-bold fs-5" style="color: var(--accent);"><?= $model['rating'] ?></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="#ffc107" stroke="#ffc107" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                            </div>
                            <div class="small text-muted"><?= $model['ratingCount'] ?> оценок</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-6">
                    <div class="p-3 bg-light rounded-4 d-flex align-items-center gap-3">
                        <div class="text-primary bg-white rounded-circle p-2 shadow-sm d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package">
                                <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                                <path d="M12 22V12" />
                                <polyline points="3.29 7 12 12 20.71 7" />
                                <path d="m7.5 4.27 9 5.15" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-dark small">Активные</div>
                            <div class="fw-bold fs-5 text-dark"><?= $model['active'] ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 bg-light rounded-4 d-flex align-items-center gap-3">
                        <div class="text-success bg-white rounded-circle p-2 shadow-sm d-flex align-items-center justify-content-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package-check">
                                <path d="m16 16 2 2 4-4" />
                                <path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14" />
                                <path d="m7.5 4.27 9 5.15" />
                                <polyline points="3.29 7 12 12 20.71 7" />
                                <line x1="12" x2="12" y1="22" y2="12" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-dark small">Выполненные</div>
                            <div class="fw-bold fs-5 text-dark"><?= $model['completed'] ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
