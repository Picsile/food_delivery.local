<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "rating".
 *
 * @property int $id
 * @property int $user_id
 * @property int $courier_id
 * @property int $order_id
 * @property int $point
 *
 * @property User $courier
 * @property Order $order
 * @property User $user
 */
class Rating extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rating';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'courier_id', 'order_id', 'point'], 'required'],
            [['user_id', 'courier_id', 'order_id', 'point'], 'integer'],
            [['point'], 'in', 'range' => [1, 2, 3, 4, 5]],
            // Проверка уникальности оценки для заказа одним пользователем
            [['order_id'], 'unique', 'targetAttribute' => ['user_id', 'order_id'], 'message' => 'Вы уже оценили этот заказ'],
            [['courier_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['courier_id' => 'id']],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'courier_id' => 'Курьер',
            'order_id' => 'Заказ',
            'point' => 'Оценка',
        ];
    }

    /**
     * Gets query for [[Courier]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourier()
    {
        return $this->hasOne(User::class, ['id' => 'courier_id']);
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Получить среднюю оценку курьера
     * @param int $courier_id
     * @return float
     */
    public static function getCourierAverageRating($courier_id)
    {
        $average = static::find()
            ->where(['courier_id' => $courier_id])
            ->average('point');
        
        return $average ? round($average, 1) : 0;
    }

    /**
     * Получить количество оценок курьера
     * @param int $courier_id
     * @return int
     */
    public static function getCourierRatingCount($courier_id)
    {
        return static::find()
            ->where(['courier_id' => $courier_id])
            ->count();
    }

    /**
     * Получить оценку пользователя для заказа
     * @param int $user_id
     * @param int $order_id
     * @return Rating|null
     */
    public static function getUserRatingForOrder($user_id, $order_id)
    {
        return static::findOne([
            'user_id' => $user_id,
            'order_id' => $order_id
        ]);
    }

}
