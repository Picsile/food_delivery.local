<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var app\models\Product $model */

$this->title = 'Добавление нового продукта';
// $this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-create">

    <div class="d-flex justify-content-center w-100">

        <div class="form-wrapper w-50">
            <div class="form form-create-category w-100 border rounded-5 shadow-sm">
                <h3><?= Html::encode($this->title) ?></h3>

                <?= $this->render('_form', [
                    'model' => $model,
                    'imageModel' => $imageModel,
                ]) ?>
            </div>
        </div>
    </div>

</div>