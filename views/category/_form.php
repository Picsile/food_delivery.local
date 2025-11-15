<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Category $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="category-form">

    <?php $form = ActiveForm::begin(); ?>


    <Div class="d-flex flex-wrap align-items-start">
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

        <div class="form-group btn-side">
            <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        </div>
    </Div>


    <?php ActiveForm::end(); ?>

</div>