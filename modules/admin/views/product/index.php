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

    <div class="d-flex justify-content-between align-items-center pb-3">
        <h2 class="order-title text-dark "><?= Html::encode($this->title) ?></h2>

        <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg> Добавить новый продукт', ['create'], ['class' => 'btn btn-accent d-flex align-items-center gap-1 px-3 rounded-4']) ?>
    </div>

    <?php Pjax::begin(); ?>

    <div class="filters-wrapper d-flex flex-row justify-content-between gap-2 max-w-100">
        <div class="d-flex gap-2">
            <?= $dataProvider->sort->link('cost', ['class' => 'filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>
            <?= $dataProvider->sort->link('title', ['class' => 'filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>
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