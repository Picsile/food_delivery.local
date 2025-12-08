<?php

use app\models\Grade;
use yii\bootstrap5\Html;
use yii\web\JqueryAsset;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Comment $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array|string|null $action */
?>

<div class="comment-form">

    <?php
    $likeActive = (int)$model->grade_id === 1;
    $dislikeActive = (int)$model->grade_id === 2;
    ?>

    <?php $form = ActiveForm::begin(['action' => $action ?? null]); ?>

    <div class="d-flex flex-column gap-3">

        <div class="d-flex flex-column gap-1">
            <?= $form->field($model, 'grade_id', ['options' => ['class' => 'mb-0']])->dropDownList(Grade::getGrades(), ['class' => 'd-none', 'prompt' => 'Выберите что-то']) ?>

            <div class="d-flex gap-2">

                <div class="btn-grade-like like px-4 py-2 border border-2 rounded-4<?= $likeActive ? ' active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-up-icon lucide-thumbs-up">
                        <path d="M7 10v12" />
                        <path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
                    </svg>
                </div>

                <div class="btn-grade-dislike px-4 py-2 border border-2 rounded-4<?= $dislikeActive ? ' active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-down-icon lucide-thumbs-down">
                        <path d="M17 14V2" />
                        <path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z" />
                    </svg>
                </div>
            </div>
        </div>

        <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>

        <div class="form-group">
            <?= Html::submitButton('Оставить отзыв', ['class' => 'btn btn-accent w-100 fs-5 py-3 rounded-4 mt-3']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<?php $this->registerJsFile('js/feedback.js', ['depends' => JqueryAsset::class]) ?>