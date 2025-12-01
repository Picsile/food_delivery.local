<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Comment $model */

$this->title = 'Оценка товара';
$this->params['breadcrumbs'][] = ['label' => 'Comments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="comment-create">

    <h3><?= Html::encode($this->title) ?></h3>

    <?= $product->title ?>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
