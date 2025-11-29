<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'surname',
            'patronymic',
            'login',
            'email:email',
            'phone',
            'password',
            'role_id',
            'auth_key',
        ],
    ]) ?>

    <?= Html::a('Сделать пользователем', ['change-role', 'id' => $model->id, 'title' => 'Client'], ['class' => 'btn btn-primary', 'data-method' => 'post']) ?>
    <?= Html::a('Сделать сборщиком', ['change-role', 'id' => $model->id, 'title' => 'Piker'], ['class' => 'btn btn-primary', 'data-method' => 'post']) ?>
    <?= Html::a('Сделать курьером', ['change-role', 'id' => $model->id, 'title' => 'Courier'], ['class' => 'btn btn-primary', 'data-method' => 'post']) ?>

</div>