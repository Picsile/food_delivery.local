<?php

use app\models\Role;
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
        <?= $form->field($model, 'role_id')->label(false)->dropDownList(Role::getRoles(), ['prompt' => 'Роль', 'class' => 'filter filter-search']) ?>

        <?= Html::submitButton('Поиск', ['class' => 'btn btn-primary filter']) ?>

        <?= Html::a('Сбросить', '/admin/user/index', ['class' => 'btn btn-outline-secondary filter filter-reset']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>