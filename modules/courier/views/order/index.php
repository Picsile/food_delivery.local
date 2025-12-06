<?php

use app\models\Order;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\web\JqueryAsset;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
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

    <div class="orders-courier">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemOptions' => ['class' => 'item'],
            'itemView' => 'item',
        ]) ?>
    </div>

    <?php Pjax::end(); ?>
</div>
<?php $this->registerJsFile('js/order-courier.js', ['depends' => JqueryAsset::class]) ?>