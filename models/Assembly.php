<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "assembly".
 *
 * @property int $order_id
 * @property int $picker_id
 *
 * @property Order $order
 * @property User $picker
 */
class Assembly extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'assembly';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['picker_id'], 'required'],
            [['picker_id'], 'integer'],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
            [['picker_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['picker_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'order_id' => 'Order ID',
            'picker_id' => 'Picker ID',
        ];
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
     * Gets query for [[Picker]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPicker()
    {
        return $this->hasOne(User::class, ['id' => 'picker_id']);
    }

}
