<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\Category $model */

$this->title = 'Изменение категории';
// $this->params['breadcrumbs'][] = ['label' => 'Categories', 'url' => ['index']];
// $this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
// $this->params['breadcrumbs'][] = 'Update';
?>
<div class="category-update">

    <div class="d-flex justify-content-center w-100">

        <div class="form-wrapper">

            <div class="form form-create-category border rounded-5 shadow-sm">

                <h3><?= Html::encode($this->title) ?> / <span class="fs-4"><?= $model->title ?></span></h3>

                <?= $this->render('_form', [
                    'model' => $model,
                ]) ?>
            </div>
        </div>
    </div>

</div>