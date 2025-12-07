<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Category $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="category-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="d-flex flex-wrap align-items-start gap-3">
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

        <div class="btn-side">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-accent px-4']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>