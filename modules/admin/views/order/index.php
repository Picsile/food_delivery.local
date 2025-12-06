<?php

use app\models\Order;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\web\JqueryAsset;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\OrderSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заказы';
// $this->params['breadcrumbs'][] = $this->title;

function renderImgPreview($OrderItems): string
{
    $resHTML = '';
    foreach ($OrderItems as $item) {
        $resHTML .=
            '<div class="carousel-item ' . (!$resHTML ? 'active' : '') . ' h-100">
            <img src="/img/product/' . $item->product->productImage->photo . '" class="d-block" alt="...">
        </div>';
    }
    return $resHTML;
}
?>
<div class="order-index">
    <div class="header-border"></div>

    <h2 class="order-title text-dark pb-3"><?= Html::encode($this->title) ?></h2>

    <?php Pjax::begin([
        'id' => 'orders-pjax',
    ]); ?>

    <div class="filters-wrapper d-flex flex-row justify-content-between gap-2 max-w-100">
        <div class="d-flex gap-2">
            <?= $dataProvider->sort->link('id', ['class' => 'filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>
            <?= $dataProvider->sort->link('created_at', ['class' => 'filter d-flex align-items-center gap-2 text-decoration-none px-4 rounded-4']) ?>
        </div>
        <?= $this->render('_search', ['model' => $searchModel]); ?>
    </div>

    <div id="orders">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemOptions' => ['class' => 'item'],
            'itemView' => 'item',
            'viewParams' => [
                'delivery' => $delivery,
            ],
        ]) ?>
    </div>

    <?php Pjax::end(); ?>
</div>
<?php $this->registerJsFile('js/order-admin.js', ['depends' => JqueryAsset::class]) ?>