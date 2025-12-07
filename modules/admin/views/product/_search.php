<?php

use app\models\Category;
use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ProductSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="product-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <div class="d-flex gap-2">
        <?= $form->field($model, 'category_id')->label(false)->dropDownList(Category::getCategories(), ['prompt' => 'Категория', 'class' => 'filter d-flex align-items-center gap-2 text-decoration-none ps-4 rounded-4']) ?>

        <?= Html::submitButton('Поиск', ['class' => 'btn btn-primary filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>

        <?= Html::a('Сбросить', 'index', ['class' => 'btn btn-outline-secondary filter filter-reset d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>