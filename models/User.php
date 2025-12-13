<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $name
 * @property string $surname
 * @property string|null $patronymic
 * @property string $login
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property int $role_id
 * @property string $auth_key
 *
 * @property Address[] $addresses
 * @property Assembly[] $assemblies
 * @property Cart[] $carts
 * @property Comment[] $comments
 * @property Complaint[] $complaints
 * @property Delivery[] $deliveries
 * @property FeaturedProducts[] $featuredProducts
 * @property Order[] $orders
 * @property Rating[] $ratings
 * @property Rating[] $ratingsGiven
 * @property Role $role
 */
class User extends ActiveRecord implements IdentityInterface
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['patronymic'], 'default', 'value' => null],
            [['name', 'surname', 'login', 'email', 'phone', 'password', 'role_id', 'auth_key'], 'required'],
            [['role_id'], 'integer'],
            [['name', 'surname', 'patronymic', 'login', 'email', 'phone', 'password', 'auth_key'], 'string', 'max' => 255],
            [['login'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Role::class, 'targetAttribute' => ['role_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'surname' => 'Surname',
            'patronymic' => 'Patronymic',
            'login' => 'Логин',
            'email' => 'Email',
            'phone' => 'Phone',
            'password' => 'Password',
            'role_id' => 'Role ID',
            'auth_key' => 'Auth Key',
        ];
    }

    /**
     * Gets query for [[Addresses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAddresses()
    {
        return $this->hasMany(Address::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Assemblies]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssemblies()
    {
        return $this->hasMany(Assembly::class, ['picker_id' => 'id']);
    }

    /**
     * Gets query for [[Carts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarts()
    {
        return $this->hasMany(Cart::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Comments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(Comment::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Complaints]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComplaints()
    {
        return $this->hasMany(Complaint::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Deliveries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDeliveries()
    {
        return $this->hasMany(Delivery::class, ['courier_id' => 'id']);
    }

    /**
     * Gets query for [[FeaturedProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeaturedProducts()
    {
        return $this->hasMany(FeaturedProducts::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Orders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Ratings]].
     * Рейтинги, полученные курьером
     * @return \yii\db\ActiveQuery
     */
    public function getRatings()
    {
        return $this->hasMany(Rating::class, ['courier_id' => 'id']);
    }

    /**
     * Gets query for [[RatingsGiven]].
     * Рейтинги, выставленные пользователем
     * @return \yii\db\ActiveQuery
     */
    public function getRatingsGiven()
    {
        return $this->hasMany(Rating::class, ['user_id' => 'id']);
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * Finds an identity by the given token.
     *
     * @param string $token the token to be looked for
     * @return IdentityInterface|null the identity object that matches the given token.
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    /**
     * @return int|string current user ID
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @return string|null current user auth key
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * @param string $authKey
     * @return bool|null if auth key is valid for current user
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public static function findBylogin($login): User | null
    {
        return static::findOne(['login' => $login]);
    }

    public function validatePassword($password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    public function getIsClient(): bool
    {
        return $this->role_id == '1';
    }

    public function getIsAdmin(): bool
    {
        return $this->role_id == '2';
    }

    public function getIsPiker(): bool
    {
        return $this->role_id == '3';
    }

    public function getIsCourier(): bool
    {
        return $this->role_id == '4';
    }

    public static function getCouriers(): array
    {
        $couriersData = static::find()
            ->select(['id', 'name', 'surname', 'patronymic'])
            ->where(['role_id' => 4])
            ->asArray()
            ->all();

        $couriers = [];
        foreach ($couriersData as $courier) {
            $couriers[$courier['id']] = $courier['name'] . ' ' . $courier['surname'] . ' ' . $courier['patronymic'];
        }

        return $couriers;
    }
}
