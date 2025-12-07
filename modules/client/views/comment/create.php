<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Comment $model */

$this->title = 'Оценка товара';
$this->params['breadcrumbs'][] = ['label' => 'Comments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="comment-create">

    <div class="d-flex justify-content-center w-100">

        <div class="form-wrapper w-50">
            <div class="form form-create-category w-100 border rounded-5 shadow-sm">
                <h3><?= Html::encode($this->title) ?></h3>

                <?= $this->render('_form', [
                    'model' => $model,
                ]) ?>
            </div>
        </div>
    </div>
</div>