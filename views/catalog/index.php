<?php

use Symfony\Component\VarDumper\VarDumper;
use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\ProductSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Каталог';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">
    <div class="header-border"></div>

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