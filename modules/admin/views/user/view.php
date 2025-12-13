<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = $model->name . ' ' . $model->surname;
$this->params['breadcrumbs'][] = ['label' => 'Пользователи', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">
    <div class="header-border"></div>

    <div class="d-flex align-items-center gap-4 pb-4">
        <div class="user-avatar d-flex align-items-center justify-content-center rounded-4 border shadow-sm" style="width: 80px; height: 80px; background: linear-gradient(135deg, rgba(245, 154, 63, 0.1), rgba(236, 95, 83, 0.1));">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user" style="color: var(--accent);">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
        </div>
        <div>
            <h1 class="order-title text-dark mb-2 fs-2"><?= Html::encode($this->title) ?></h1>
            <span class="d-flex align-items-center gap-2 text-muted fs-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check">
                    <path d="M20 13c0 5-3.5 7.5-8 7.5s-8-2.5-8-7.5c0-1.3.5-2.5 1.4-3.5L12 3l6.6 6.5c.9 1 1.4 2.2 1.4 3.5z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                <?= $model->role->title ?>
            </span>
        </div>
    </div>

    <!-- Основная информация -->
    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="card-title d-flex align-items-center gap-3 mb-4 fs-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-circle" style="color: var(--accent);">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="10" r="3"/>
                            <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/>
                        </svg>
                        Личная информация
                    </h4>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-item">
                                <label class="text-muted mb-2 fs-6">Имя</label>
                                <div class="fw-medium fs-5"><?= Html::encode($model->name) ?></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-item">
                                <label class="text-muted mb-2 fs-6">Фамилия</label>
                                <div class="fw-medium fs-5"><?= Html::encode($model->surname) ?></div>
                            </div>
                        </div>
                        <?php if ($model->patronymic): ?>
                        <div class="col-sm-6">
                            <div class="info-item">
                                <label class="text-muted mb-2 fs-6">Отчество</label>
                                <div class="fw-medium fs-5"><?= Html::encode($model->patronymic) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="card-title d-flex align-items-center gap-3 mb-4 fs-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-contact" style="color: var(--accent);">
                            <path d="M17 18a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2"/>
                            <rect width="18" height="18" x="3" y="4" rx="2"/>
                            <circle cx="12" cy="10" r="2"/>
                            <line x1="8" x2="8" y1="2" y2="4"/>
                            <line x1="16" x2="16" y1="2" y2="4"/>
                        </svg>
                        Контакты
                    </h4>
                    <div class="d-flex flex-column gap-3">
                        <div class="info-item">
                            <label class="text-muted mb-2 fs-6 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-10 5L2 7"/>
                                </svg>
                                Email
                            </label>
                            <div class="fw-medium fs-5"><?= Html::encode($model->email) ?></div>
                        </div>
                        <div class="info-item">
                            <label class="text-muted mb-2 fs-6 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                Телефон
                            </label>
                            <div class="fw-medium fs-5"><?= Html::encode($model->phone) ?></div>
                        </div>
                        <div class="info-item">
                            <label class="text-muted mb-2 fs-6 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-check">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <polyline points="16,11 18,13 22,9"/>
                                </svg>
                                Логин
                            </label>
                            <div class="fw-medium fs-5"><?= Html::encode($model->login) ?></div>
                        </div>

                        <?php if ($model->isCourier): ?>
                        <div class="info-item">
                            <label class="text-muted mb-2 fs-6 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-truck">
                                    <path d="M14 18V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
                                    <path d="M15 18H9" />
                                    <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
                                    <circle cx="17" cy="18" r="2" />
                                    <circle cx="7" cy="18" r="2" />
                                </svg>
                                Курьер
                            </label>
                            <div class="fw-medium fs-5">
                                <?= Html::encode($model->surname . ' ' . $model->name . ' ' . $model->patronymic) ?>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <label class="text-muted mb-2 fs-6 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star">
                                    <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/>
                                </svg>
                                Рейтинг курьера
                            </label>
                            <div class="fw-medium fs-5">
                                <?php 
                                $averageRating = \app\models\Rating::getCourierAverageRating($model->id);
                                $ratingCount = \app\models\Rating::getCourierRatingCount($model->id);
                                ?>
                                <?php if ($ratingCount > 0): ?>
                                    <span style="color: var(--accent);">★</span> <?= $averageRating ?>/5 
                                    <small class="text-muted">(<?= $ratingCount ?> <?= $ratingCount == 1 ? 'оценка' : ($ratingCount < 5 ? 'оценки' : 'оценок') ?>)</small>
                                <?php else: ?>
                                    <span class="text-muted">Нет оценок</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Управление ролями -->
    <div class="card border shadow-sm rounded-4">
        <div class="card-body p-4">
            <h4 class="card-title d-flex align-items-center gap-3 mb-4 fs-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings" style="color: var(--accent);">
                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                Управление ролями
            </h4>
            <div class="d-flex flex-wrap gap-3">
                <?php if ($model->role_id != 1): ?>
                    <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Пользователь', ['change-role', 'id' => $model->id, 'title' => 'Client'], ['class' => 'btn btn-outline-primary d-flex align-items-center gap-2 rounded-4 px-4 py-2 fs-6', 'data-method' => 'post']) ?>
                <?php endif; ?>
                
                <?php if ($model->role_id != 3): ?>
                    <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package"><line x1="16.5" x2="7.5" y1="9.4" y2="4.21"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.29,7 12,12 20.71,7"/><line x1="12" x2="12" y1="22" y2="12"/></svg> Сборщик', ['change-role', 'id' => $model->id, 'title' => 'Piker'], ['class' => 'btn btn-outline-success d-flex align-items-center gap-2 rounded-4 px-4 py-2 fs-6', 'data-method' => 'post']) ?>
                <?php endif; ?>
                
                <?php if ($model->role_id != 4): ?>
                    <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-truck"><path d="M14 18V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg> Курьер', ['change-role', 'id' => $model->id, 'title' => 'Courier'], ['class' => 'btn btn-outline-warning d-flex align-items-center gap-2 rounded-4 px-4 py-2 fs-6', 'data-method' => 'post']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>