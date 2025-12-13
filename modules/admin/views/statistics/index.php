<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var int $activeOrdersCount */
/** @var int $completedOrdersCount */
/** @var float $totalEarnings */
/** @var yii\data\ArrayDataProvider $dataProvider */

$this->title = 'Статистика';
?>
<div class="statistics-index">
    <div class="header-border"></div>

    <h2 class="text-dark pb-3"><?= Html::encode($this->title) ?></h2>

    <!-- Global Stats -->
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <div class="col">
            <div class="card h-100 shadow-sm border rounded-5 border-0">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-5">
                    <div class="mb-3 text-primary bg-white rounded-circle p-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package">
                            <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z" />
                            <path d="M12 22V12" />
                            <polyline points="3.29 7 12 12 20.71 7" />
                            <path d="m7.5 4.27 9 5.15" />
                        </svg>
                    </div>
                    <div class="text-center">
                        <div class="text-muted fs-5 mb-1">Активные заказы</div>
                        <div class="display-5 fw-bold text-dark"><?= $activeOrdersCount ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 shadow-sm border rounded-5 border-0">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-5">
                    <div class="mb-3 text-success bg-white rounded-circle p-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package-check">
                            <path d="m16 16 2 2 4-4" />
                            <path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14" />
                            <path d="m7.5 4.27 9 5.15" />
                            <polyline points="3.29 7 12 12 20.71 7" />
                            <line x1="12" x2="12" y1="22" y2="12" />
                        </svg>
                    </div>
                    <div class="text-center">
                        <div class="text-muted fs-5 mb-1">Выполненные заказы</div>
                        <div class="display-5 fw-bold text-dark"><?= $completedOrdersCount ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 shadow-sm border rounded-5 border-0">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-5">
                    <div class="mb-3 text-warning bg-white rounded-circle p-3 shadow-sm d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wallet">
                            <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                            <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                        </svg>
                    </div>
                    <div class="text-center">
                        <div class="text-muted fs-5 mb-1">Общий заработок</div>
                        <div class="display-5 fw-bold text-dark">
                            <?= number_format($totalEarnings / 10, 0, '.', ' ') ?> ₽
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Couriers List -->
    <h3 class="mb-4 text-dark">Курьеры</h3>
    
    <?php Pjax::begin(['id' => 'couriers-pjax']); ?>
    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'options' => ['class' => 'row row-cols-1 row-cols-lg-2 g-4'],
        'itemOptions' => ['tag' => false],
        'itemView' => 'item',
        'layout' => "{items}\n<div class='col-12 mt-4'>{pager}</div>",
    ]) ?>
    <?php Pjax::end(); ?>
</div>
