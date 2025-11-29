<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\Category $model */

$this->title = 'Изменение категории: ' . $model->title;
// $this->params['breadcrumbs'][] = ['label' => 'Categories', 'url' => ['index']];
// $this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
// $this->params['breadcrumbs'][] = 'Update';
?>
<div class="category-update">

    <div class="d-flex justify-content-center w-100">
        <div class="form-wrapper">
            <div class="form form-create-category">
                <h3><?= Html::encode($this->title) ?></h3>

                <?= $this->render('_form', [
                    'model' => $model,
                ]) ?>
            </div>
        </div>
    </div>

</div>