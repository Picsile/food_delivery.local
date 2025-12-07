<?php

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Управление пользователями';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">
    <div class="header-border"></div>

    <div class="d-flex justify-content-between align-items-center pb-3">
        <h2 class="order-title text-dark "><?= Html::encode($this->title) ?></h2>
    </div>

    <?php Pjax::begin(); ?>

    <div class="filters-wrapper d-flex flex-row justify-content-between gap-2 max-w-100">
        <div class="d-flex gap-2">
            <?= $dataProvider->sort->link('login', ['class' => 'filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>
        </div>
        <?= $this->render('_search', ['model' => $searchModel]); ?>
    </div>

    <div class="users">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'pager' => [
                'class' => LinkPager::class,
            ],
            'itemOptions' => ['class' => 'item'],
            'itemView' => 'item',
        ]) ?>
    </div>

    <?php Pjax::end(); ?>

</div>