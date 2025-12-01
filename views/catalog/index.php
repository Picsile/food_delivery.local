<?php

use app\models\FeaturedProducts;
use Symfony\Component\VarDumper\VarDumper;
use yii\helpers\Html;
use yii\web\JqueryAsset;
use yii\widgets\LinkPager;
use yii\widgets\ListView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\ProductSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Каталог';
// $this->params['breadcrumbs'][] = $this->title;

// Запрашиваем список избранных товаров
$featuredProductIds = [];
if (Yii::$app->user->identity?->isClient) {
    $featuredProductIds = FeaturedProducts::getFeaturedProductsClient(Yii::$app->user->id);
}
?>
<div class="product-index">
    <div class="header-border"></div>

    <?php Pjax::begin([
        'id' => 'catalog-pjax',
        'enablePushState' => false,
    ]); ?>

    <div class="d-flex justify-content-between gap-2">
        <div class="d-flex gap-2">
            <?= $dataProvider->sort->link('cost', ['class' => 'filter']) ?>
            <?= $dataProvider->sort->link('title', ['class' => 'filter']) ?>
        </div>
        <?= $this->render('_search', ['model' => $searchModel]); ?>
    </div>

    <div class="catalog">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'pager' => [
                'class' => LinkPager::class,
            ],
            'itemOptions' => ['class' => 'item'],
            'itemView' => 'item',
            'viewParams' => ['featuredProductIds' => $featuredProductIds],
        ]) ?>
    </div>

    <?php Pjax::end(); ?>

</div>
<?php $this->registerJsFile('js/catalog.js', ['depends' => JqueryAsset::class]) ?>