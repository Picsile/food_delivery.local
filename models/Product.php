<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property int $category_id
 * @property string $title
 * @property string $description
 * @property float $cost
 * @property int $energy
 * @property float $proteins
 * @property float $fats
 * @property float $carbohydrates
 * @property float $weight
 * @property int $shelf_life_in_days
 * @property int $amount
 *
 * @property CartItem[] $cartItems
 * @property Category $category
 * @property Comment[] $comments
 * @property FeaturedProducts[] $featuredProducts
 * @property OrderItem[] $orderItems
 * @property ProductImage $productImage
 */
class Product extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category_id', 'title', 'description', 'cost', 'energy', 'proteins', 'fats', 'carbohydrates', 'weight', 'shelf_life_in_days', 'amount'], 'required'],
            [['category_id', 'energy', 'shelf_life_in_days', 'amount'], 'integer'],
            [['description'], 'string'],
            [['cost', 'proteins', 'fats', 'carbohydrates', 'weight'], 'number'],
            [['title'], 'string', 'max' => 255],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Код товара',
            'category_id' => 'Категория',
            'title' => 'Название',
            'description' => 'Описание',
            'cost' => 'Цена',
            'energy' => 'Энергитическая ценность',
            'proteins' => 'Белки',
            'fats' => 'Жиры',
            'carbohydrates' => 'Углеводы',
            'weight' => 'Вес',
            'shelf_life_in_days' => 'Срок годности (в днях)',
            'amount' => 'Количество на складе',
        ];
    }

    /**
     * Gets query for [[CartItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCartItems()
    {
        return $this->hasMany(CartItem::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[Comments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(Comment::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[FeaturedProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeaturedProducts()
    {
        return $this->hasMany(FeaturedProducts::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[OrderItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductImage]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductImage()
    {
        return $this->hasOne(ProductImage::class, ['product_id' => 'id']);
    }

    public function getLikesCount(): int
    {
        return (int)$this->getComments()
            ->andWhere(['grade_id' => 1])
            ->count();
    }

    public function getDislikesCount(): int
    {
        return (int)$this->getComments()
            ->andWhere(['grade_id' => 2])
            ->count();
    }
}
