<?php

namespace app\models;

use Exception;
use Yii;

/**
 * This is the model class for table "order".
 *
 * @property int $id
 * @property int $user_id
 * @property int $address_id
 * @property string $phone
 * @property string $comment
 * @property int $pay_type_id
 * @property int $amount
 * @property float $sum
 * @property int $status_id
 * @property string $created_at
 *
 * @property Address $address
 * @property Assembly $assembly
 * @property Complaint[] $complaints
 * @property Delivery $delivery
 * @property OrderItem[] $orderItems
 * @property PayType $payType
 * @property Status $status
 * @property User $user
 */
class Order extends \yii\db\ActiveRecord
{
    const SCENARIO_SELECT_ADDRESS = 'select_address';
    const SCENARIO_NEW_ADDRESS = 'new_adress';

    public $add_address;
    public $new_address;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone', 'pay_type_id'], 'required'],
            [['user_id', 'address_id', 'pay_type_id', 'amount', 'status_id'], 'integer'],
            [['comment'], 'string'],
            [['sum'], 'number'],
            [['created_at'], 'safe'],
            [['phone'], 'string', 'max' => 255],
            ['phone', 'match', 'pattern' => '/^\+7\([\d]{3}\)\-[\d]{3}\-[\d]{2}\-[\d]{2}$/', 'message' => 'Номер телефона указан неверно.'],
            [['pay_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => PayType::class, 'targetAttribute' => ['pay_type_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => Status::class, 'targetAttribute' => ['status_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],

            [['address_id'], 'required', 'on' => self::SCENARIO_SELECT_ADDRESS],
            [['address_id'], 'exist', 'skipOnError' => true, 'targetClass' => Address::class, 'targetAttribute' => ['address_id' => 'id'], 'on' => self::SCENARIO_SELECT_ADDRESS],

            [['add_address'], 'boolean'],
            [['new_address'], 'required', 'on' => self::SCENARIO_NEW_ADDRESS],
            [['new_address'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'address_id' => 'Адресс',
            'add_address' => 'Добавить новый адресс',
            'new_address' => 'Введите новый адресс',
            'phone' => 'Номер телефона',
            'comment' => 'Комментарий к заказу',
            'pay_type_id' => 'Способ оплаты',
            'amount' => 'Количество товаров',
            'sum' => 'Сумма заказа',
            'status_id' => 'Статус заказа',
            'created_at' => 'Время создания заказа',
        ];
    }

    /**
     * Gets query for [[Address]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAddress()
    {
        return $this->hasOne(Address::class, ['id' => 'address_id']);
    }

    /**
     * Gets query for [[Assembly]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssembly()
    {
        return $this->hasOne(Assembly::class, ['order_id' => 'id']);
    }

    /**
     * Gets query for [[Complaints]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComplaints()
    {
        return $this->hasMany(Complaint::class, ['order_id' => 'id']);
    }

    /**
     * Gets query for [[Delivery]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDelivery()
    {
        return $this->hasOne(Delivery::class, ['order_id' => 'id']);
    }

    /**
     * Gets query for [[OrderItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    /**
     * Gets query for [[PayType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayType()
    {
        return $this->hasOne(PayType::class, ['id' => 'pay_type_id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(Status::class, ['id' => 'status_id']);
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

    public function createOrder($cart_id)
    {
        $cart = Cart::findOne($cart_id);

        if ($this->add_address && $this->new_address) {
            $address = new Address();
            $address->user_id = Yii::$app->user->id;
            $address->address = $this->new_address;
            $address->save();
            $this->address_id = $address->id;
        }

        $this->user_id = Yii::$app->user->id;
        $this->amount = $cart->amount;
        $this->sum = $cart->sum;
        $this->status_id = Status::getStatusByAlias('New');

        if ($this->save()) {
            if (!$this->createOrderItem($cart_id)) {
                $cart->delete();
            } else {
                $cart->delete();
            }
        }
    }

    public function createOrderItem($cart_id)
    {
        $cart = Cart::findOne($cart_id);
        try {
            if ($cartItems = CartItem::find()->where(['cart_id' => $cart_id])->all()) {

                foreach ($cartItems as $item) {
                    $orderItem = new OrderItem();
                    $orderItem->order_id = $this->id;
                    $orderItem->load($item->attributes, '');
                    $orderItem->save();
                }
            }
            return true;
        } catch (Exception $e) {
            if (isset($order) && $order->id) {
                $order->delete();
            }
            Yii::debug($e->getMessage());
            return false;
        }
    }
}
