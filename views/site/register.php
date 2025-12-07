<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Регистрация';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="d-flex justify-content-center w-100">

    <div class="position-relative form-wrapper">
        
        <div class="form form-register p-5 border rounded-5 shadow-sm">
            <h3><?= Html::encode($this->title) ?></h3>

            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

            <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>

            <?= $form->field($model, 'surname') ?>

            <?= $form->field($model, 'patronymic') ?>

            <?= $form->field($model, 'login') ?>

            <?= $form->field($model, 'email') ?>

            <?= $form->field($model, 'phone')->widget(\yii\widgets\MaskedInput::class, [
                'mask' => '+7(999)-999-99-99',
            ]) ?>

            <?= $form->field($model, 'password')->passwordInput() ?>

            <?= $form->field($model, 'password_repeat')->passwordInput() ?>

            <?= $form->field($model, 'rules')->checkbox() ?>

            <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-form btn-accent btn-info w-100 text-light rounded-4', 'name' => 'contact-button']) ?>

            <?php ActiveForm::end(); ?>
        </div>

        <div class="decor-circle-orange"></div>
        <div class="decor-circle-pink"></div>
        <div class="decor-circle-green"></div>
        <div class="decor-circle-yellow"></div>
    </div>
</div>