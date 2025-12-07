<?php

use app\models\Address;
use app\models\PayType;
use yii\bootstrap5\Html;
use yii\web\JqueryAsset;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Order $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="order-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'address_id')->dropDownList(Address::getAddress(), ['prompt' => 'Выберите адрес']) ?>

    <?= $form->field($model, 'add_address')->checkbox() ?>

    <?= $form->field($model, 'new_address', ['options' => ['class' => 'input-hidden disabled mb-3']])->textInput() ?>

    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true])->widget(\yii\widgets\MaskedInput::class, [
        'mask' => '+7(999)-999-99-99',
    ]) ?>

    <?= $form->field($model, 'pay_type_id')->dropDownList(PayType::getPayTypes(), ['prompt' => 'Выберите способ оплаты']) ?>

    <div class="form-group">
        <?= Html::submitButton('Оформить заказ', ['class' => 'btn btn-form btn-accent w-100 fs-5 rounded-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<?php $this->registerJsFile('js/createOrder.js', ['depends' => JqueryAsset::class]) ?>