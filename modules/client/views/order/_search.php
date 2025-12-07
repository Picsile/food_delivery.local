<?php

use app\models\Address;
use app\models\Status;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\client\models\OrderSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="order-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <div class="d-flex gap-2">
        <?= $form->field($model, 'address_id')->label(false)->dropDownList(Address::getAddress(), ['prompt' => 'Адресс', 'class' => 'filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>
        <?= $form->field($model, 'status_id')->label(false)->dropDownList(Status::getStatuses(), ['prompt' => 'Статус', 'class' => 'filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>

        <?= Html::submitButton('Поиск', ['class' => 'btn btn-primary filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>

        <?= Html::a('Сбросить', 'index', ['class' => 'btn btn-outline-secondary filter filter-reset d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>