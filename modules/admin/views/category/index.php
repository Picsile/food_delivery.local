<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\LinkPager;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Управление категориями';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="category-index">
    <div class="header-border"></div>

    <div class="d-flex justify-content-between align-items-center pb-4">
        <h3><?= Html::encode($this->title) ?></h3>

        <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg> Добавить новую категорию', ['create'], ['class' => 'btn btn-accent d-flex align-items-center gap-1 py-2']) ?>
    </div>

    <div class="categoryes">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'pager' => [
                'class' => LinkPager::class,
            ],
            'itemOptions' => ['class' => 'item'],
            'itemView' => 'item',
        ]) ?>
    </div>



</div>