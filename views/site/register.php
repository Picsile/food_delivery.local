<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Регистрация';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="w-100 d-flex justify-content-center">

    <div class="register-form p-5 border">
        <h3 class="mb-4"><?= Html::encode($this->title) ?></h3>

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

        <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-info w-100 text-light', 'name' => 'contact-button']) ?>

        <?php ActiveForm::end(); ?>
    </div>

</div>