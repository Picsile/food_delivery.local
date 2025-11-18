<?php

namespace app\models;

use Symfony\Component\VarDumper\VarDumper;
use Yii;
use yii\base\Model;

/**
 * ContactForm is the model behind the contact form.
 */
class RegisterForm extends Model
{
    public $name;
    public $surname;
    public $patronymic;
    public $login;
    public $email;
    public $phone;
    public $password;
    public $password_repeat;
    public $rules;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['name', 'surname', 'login', 'email', 'phone', 'password', 'password_repeat', 'rules'], 'required'],
            [['name', 'surname', 'login', 'email', 'phone', 'password', 'password_repeat', 'rules'], 'string', 'max' => 255],

            ['name', 'match', 'pattern' => '/^[а-яё\d\s]+$/iu', 'message' => 'Поле «Имя» может содержать только символы кириллицы, пробел, тире.'],

            ['surname', 'match', 'pattern' => '/^[а-яё\d\s]+$/iu', 'message' => 'Поле «Фамилия» может содержать только символы кириллицы, пробел, тире.'],

            ['patronymic', 'match', 'pattern' => '/^[а-яё\d\s]+$/iu', 'message' => 'Поле «Отчество» может содержать только символы кириллицы, пробел, тире.'],

            ['login', 'unique', 'targetClass' => User::class],
            ['login', 'match', 'pattern' => '/^[a-z\d-]+$/i', 'message' => 'Поле «Логин» может содержать только символы латиницы, цифры, тире.'],

            ['password', 'string', 'min' => 6],
            ['password', 'match', 'pattern' => '/^[a-z\d]+$/i', 'message' => 'Поле «Пароль» может содержать только символы латиницы и цифры, не менее 6-ти символов.'],

            ['email', 'email'],

            ['phone', 'match', 'pattern' => '/^\+7\([\d]{3}\)\-[\d]{3}\-[\d]{2}\-[\d]{2}$/', 'message' => 'Номер телефона указан неверно.'],

            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают.'],

            ['rules', 'boolean'],

            ['rules', 'compare', 'compareValue' => 1, 'message' => 'Необходимо принять пользовательское соглашение.'],
        ];
    }

    /**
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'patronymic' => 'Отчество',
            'login' => 'Логин',
            'email' => 'Адресс электронной почты',
            'phone' => 'Номер телефона',
            'password' => 'Пароль',
            'password_repeat' => 'Повтор пароля',
            'rules' => 'Пользовательское соглашение',
        ];
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     * @param string $email the target email address
     * @return bool whether the model passes validation
     */
    public function register(): User | false
    {
        if ($this->validate()) {
            $user = new User();
            $user->load($this->attributes, '');
            $user->password = Yii::$app->security->generatePasswordHash($user->password);
            $user->role_id = Role::getRoleByTitle('Client');
            $user->auth_key = Yii::$app->security->generateRandomString();
            if (!$user->save()) {
                VarDumper::dump($user->errors);
                die;
            }
        }
        return $user ?? false;
    }
}
