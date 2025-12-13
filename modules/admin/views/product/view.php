<?php

use app\models\Comment;
use yii\helpers\Html;
use yii\web\JqueryAsset;
use yii\widgets\DetailView;

\yii\web\YiiAsset::register($this);

/** @var yii\web\View $this */
/** @var app\models\Product $model */

$this->title = $model->title;
?>
<div>
    <div class="header-border"></div>

    <div class="product-view d-flex justify-content-between gap-5 w-100 p-5 border rounded-5 shadow-sm">

        <div class="photo rounded-4" style="background-image: url('/img/product/<?= $model->productImage->photo ?>');">

            <div class="cost d-flex flex-row gap-2 py-2 border rounded-4 shadow-sm">
                <span><?= $model->cost + 0 ?></span>
                <span>₽</span>
            </div>
        </div>

        <div class="d-flex gap-5">

            <div class="d-flex flex-column justify-content-between">

                <div class="d-flex flex-column gap-4 w-100">
                    <?= Html::a('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-move-left-icon lucide-move-left"><path d="M6 8L2 12L6 16"/><path d="M2 12H22"/></svg> Назад', ['index'], ['class' => 'btn-back d-flex align-items-center gap-3 fs-5 rounded-4 px-0']) ?>

                    <div class="d-flex flex-column">
                        <div class="mb-2">
                            <span class="fs-2 text-black me-3">
                                <?= $model->title ?>
                            </span>
                            <span class="fs-5"><?= $model->category->title ?></span>
                        </div>

                        <div class="fs-5 mb-4">
                            <?= $model->description ?>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <div>
                                <div class="d-flex flex-column gap-1 p-3 border rounded-4 mb-3">
                                    <span class="fs-6 text-dark">Энергетическая ценность</span>
                                    <span class="fs-6">
                                        <?= $model->energy ?> ккал
                                    </span>
                                </div>

                                <div class="d-flex flex-column gap-1 p-3 border rounded-4 mb-3">
                                    <span class="fs-6 text-dark">Срок годности в днях</span>
                                    <span class="fs-6">
                                        <?= $model->shelf_life_in_days ?> дней
                                    </span>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex flex-column gap-1 p-3 border rounded-4 mb-3">
                                    <span class="fs-6 text-dark">Вес</span>
                                    <span class="fs-6">
                                        <?= $model->weight + 0 ?> кг
                                    </span>
                                </div>

                                <div class="d-flex flex-column gap-1 p-3 border rounded-4 mb-3">
                                    <span class="fs-6 text-dark">Количество на складе</span>
                                    <span class="fs-6">
                                        <?= $model->amount ?> шт
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (Yii::$app->user->identity?->isClient): ?>
                    <?= Html::a(
                        '<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart-icon lucide-shopping-cart"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg> Заказать',
                        ['/client/cart/add', 'product_id' => $model->id],
                        ['class' => 'btn btn-accent btn-add-item d-flex justify-content-center align-items-center gap-2 fs-5 py-3 rounded-4', 'data-pjax' => 0]
                    ) ?>
                <?php endif; ?>
            </div>

            <div class="border-start"></div>

            <!-- Белки жиры и тд -->
            <div class="d-flex flex-column gap-5 h-100">
                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($model->proteins / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $model->proteins + 0 ?>
                        </div>
                    </div>
                    <span>Белки</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($model->fats / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $model->fats + 0 ?>
                        </div>
                    </div>
                    <span>Жиры</span>
                </div>

                <div class="d-flex flex-column align-items-center gap-2 border-3">

                    <div class="d-flex justify-content-center align-items-center circle-wrapper rounded-circle" style="--progress: <?= ($model->carbohydrates / 10) * 360; ?>deg;">
                        <div class="circle d-flex justify-content-center align-items-center gap-2 border border-3 rounded-circle">
                            <?= $model->carbohydrates + 0 ?>
                        </div>
                    </div>
                    <span>Углеводы</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$comments = Comment::find()
    ->where(['product_id' => $model->id])
    ->orderBy(['created_at' => SORT_DESC])
    ->all();

$likesCount = $model->likesCount;
$dislikesCount = $model->dislikesCount;
$totalComments = count($comments ?? []);
?>

<div class="mt-5">
    <div class="comments border rounded-5 shadow-sm p-5 d-flex flex-column gap-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h4 class="text-dark mb-0">Комментарии</h4>

                <?php if ($likesCount || $dislikesCount): ?>
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-flex align-items-center gap-2 text-success fs-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-up-icon lucide-thumbs-up">
                                <path d="M7 10v12" />
                                <path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
                            </svg>
                            <?= $likesCount ?>
                        </span>

                        <span class="d-flex align-items-center gap-2 text-danger fs-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-down-icon lucide-thumbs-down">
                                <path d="M17 14V2" />
                                <path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z" />
                            </svg>
                            <?= $dislikesCount ?>
                        </span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="text-muted">
                Всего комментариев: <?= $totalComments ?>
            </div>
        </div>

        <div class="d-flex flex-column gap-3">
            <?php if (!empty($comments)): ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="d-flex gap-3 align-items-start p-3 border rounded-4">
                        <div class="d-flex flex-column align-items-center gap-2">
                            <?php if ((int)$comment->grade_id === 1): ?>
                                <div class="text-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-up-icon lucide-thumbs-up">
                                        <path d="M7 10v12" />
                                        <path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
                                    </svg>
                                </div>
                            <?php else: ?>
                                <div class="text-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-down-icon lucide-thumbs-down">
                                        <path d="M17 14V2" />
                                        <path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex-grow-1 d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <span class="fw-semibold text-dark">
                                    <?= $comment->user?->surname . ' ' . $comment->user?->name ?>
                                </span>
                                <span class="text-muted small">
                                    <?= Yii::$app->formatter->asDatetime($comment->created_at, 'php:d.m.Y H:i') ?>
                                </span>
                            </div>
                            <div class="fs-6">
                                <?= Html::encode($comment->comment) ?>
                            </div>
                        </div>

                        <!-- Удаление комментария -->
                         <div>
                            <?= Html::a(
                                '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-icon lucide-trash"><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>',
                                ['/admin/comment/delete', 'id' => $comment->id],
                                [
                                    'class' => 'btn btn-delete p-1',
                                    'data-confirm' => 'Вы уверены, что хотите удалить этот комментарий?',
                                    'data-method' => 'post',
                                ]
                            ) ?>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center border rounded-4 p-4 text-muted">
                    Пока нет комментариев — станьте первым!
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
<?php $this->registerJsFile('js/product.js', ['depends' => JqueryAsset::class]) ?>