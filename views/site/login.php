<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Авторизация';
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">

    <div class="d-flex justify-content-center w-100">

        <div class="form-wrapper position-relative">

            <div class="form form-login p-5 border rounded-5 shadow-sm">
                <h3 class="text-dark"><?= Html::encode($this->title) ?></h3>

                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
                ]); ?>

                <?= $form->field($model, 'login')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <?= $form->field($model, 'rememberMe')->checkbox([
                    'template' => "<div class=\"custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
                ]) ?>

                <?= Html::submitButton('Войти', ['class' => 'btn btn-form btn-accent w-100 rounded-4', 'name' => 'login-button']) ?>

                <?php ActiveForm::end(); ?>

                <div class="w-100 text-center pt-3" style="color:#999;">
                    You may login with <strong>q/q</strong> or <strong>admin/adminadmin</strong>.<br>
                    You may login with <strong>c/cccccc</strong> or <strong>p/pppppp</strong>.<br>
                </div>

                <div class="decor-circle-pink"></div>
                <div class="decor-circle-green"></div>
            </div>
        </div>
    </div>
</div>