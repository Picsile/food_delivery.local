<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Html;

/** @var app\models\Comment $model */

$this->title = 'Поделитесь впечатлением!';
// $this->params['breadcrumbs'][] = ['label' => 'Comments', 'url' => ['index']];
// $this->params['breadcrumbs'][] = $this->title;
?>
<div class="comment-create">

    <div class="header-border"></div>

    <div class="product-view d-flex justify-content-between gap-5 w-100 p-5 border rounded-5 shadow-sm">

        <div class="photo rounded-4" style="background-image: url('/img/product/<?= $product->productImage->photo ?>');">

            <div class="cost d-flex flex-row gap-2 py-2 border rounded-4 shadow-sm">
                <span><?= $product->cost + 0 ?></span>
                <span>₽</span>
            </div>
        </div>

        <div class="d-flex gap-5">

            <div class="d-flex flex-column justify-content-between">

                <div class="d-flex flex-column gap-4 w-100">

                    <div class="d-flex flex-column">
                        <div class="mb-2">
                            <span class="fs-2 text-black me-3">
                                <?= $product->title ?>
                            </span>
                            <span class="fs-5"><?= $product->category->title ?></span>
                        </div>

                        <div class="fs-5 mb-4">
                            <?= $product->description ?>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <div>
                                <div class="d-flex flex-column gap-1 p-3 border rounded-4 mb-3">
                                    <span class="fs-6 text-dark">Энергетическая ценность</span>
                                    <span class="fs-6">
                                        <?= $product->energy ?> ккал
                                    </span>
                                </div>

                                <div class="d-flex flex-column gap-1 p-3 border rounded-4 mb-3">
                                    <span class="fs-6 text-dark">Срок годности в днях</span>
                                    <span class="fs-6">
                                        <?= $product->shelf_life_in_days ?> дней
                                    </span>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex flex-column gap-1 p-3 border rounded-4 mb-3">
                                    <span class="fs-6 text-dark">Вес</span>
                                    <span class="fs-6">
                                        <?= $product->weight + 0 ?> кг
                                    </span>
                                </div>

                                <div class="d-flex flex-column gap-1 p-3 border rounded-4 mb-3">
                                    <span class="fs-6 text-dark">Количество на складе</span>
                                    <span class="fs-6">
                                        <?= $product->amount ?> шт
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-start"></div>

            <!-- Белки жиры и тд -->
            <div class="d-flex flex-column gap-5 h-100">
                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($product->proteins / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $product->proteins + 0 ?>
                        </div>
                    </div>
                    <span>Белки</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($product->fats / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $product->fats + 0 ?>
                        </div>
                    </div>
                    <span>Жиры</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($product->carbohydrates / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $product->carbohydrates + 0 ?>
                        </div>
                    </div>
                    <span>Углеводы</span>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center w-100">

        <div class="form-wrapper w-100  mt-4">
            <div class="form form-create-category w-100 p-5 border rounded-5 shadow-sm">
                <h3><?= Html::encode($this->title) ?></h3>

                <?= $this->render('_form', [
                    'model' => $model,
                ]) ?>
            </div>
        </div>
    </div>
</div>