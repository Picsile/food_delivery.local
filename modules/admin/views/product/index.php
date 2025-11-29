<?php

use yii\bootstrap5\LinkPager;
use yii\bootstrap5\Html;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\modules\admin\models\ProductController $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Управление продуктами';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">
    <div class="header-border"></div>

    <div class="d-flex justify-content-between align-items-center pb-4">
        <h3><?= Html::encode($this->title) ?></h3>

        <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg> Добавить новый продукт', ['create'], ['class' => 'btn btn-accent d-flex align-items-center gap-1 py-2']) ?>
    </div>

    <?php Pjax::begin(); ?>

    <div class="d-flex justify-content-between gap-2">
        <div class="d-flex gap-2">
            <?= $dataProvider->sort->link('cost', ['class' => 'filter']) ?>
            <?= $dataProvider->sort->link('title', ['class' => 'filter']) ?>
        </div>
        <?= $this->render('_search', ['model' => $searchModel]); ?>
    </div>

    <div class="products">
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