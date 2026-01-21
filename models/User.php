<?php

namespace app\models;
use yii\web\IdentityInterface;
use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $full_name
 * @property string $phone
 * @property string $email
 * @property string $category
 * @property int $is_admin
 *
 * @property Orders[] $orders
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    public $password_repetition;

    /**
     * ENUM field values
     */
    const CATEGORY_STUDENT = 'студент';
    const CATEGORY_PENSIONER = 'пенсионер';
    const CATEGORY_TURIST = 'турист';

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
            [['full_name'], 'match', 'pattern' => '/^[а-яё\s\-]+$/iu', 'message' => 'Только кириллица, пробелы и дефисы'],
            [['username'], 'match', 'pattern' => '/^[a-z]\w*$/i', 'message' => 'Только латиница'],
            [['is_admin'], 'default', 'value' => 0],
            [['username', 'password', 'full_name', 'phone', 'email', 'category', 'password_repetition'], 'required'],
            [['category'], 'string'],
            [['is_admin'], 'integer'],
            [['username'], 'string', 'max' => 12],
            [['password', 'full_name'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 50],
            [['email'], 'email'],
            [['password_repetition'], 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли должны совпадать'],
            [['category'], 'in', 'range' => array_keys(self::optsCategory())],
            [['username'], 'unique'],
            [['email'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Логин (латиница)',
            'password' => 'Пароль',
            'password_repetition' => 'Повторите пароль',
            'full_name' => 'ФИО (кириллица, дефис и пробел)',
            'phone' => 'Телефон',
            'email' => 'Емейл',
            'category' => 'Категория',
            'is_admin' => 'Is Admin',
        ];
    }

    /**
     * Gets query for [[Orders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Orders::class, ['user_id' => 'id']);
    }


    /**
     * column category ENUM value labels
     * @return string[]
     */
    public static function optsCategory()
    {
        return [
            self::CATEGORY_STUDENT => 'студент',
            self::CATEGORY_PENSIONER => 'пенсионер',
            self::CATEGORY_TURIST => 'турист',
        ];
    }

    /**
     * @return string
     */
    public function displayCategory()
    {
        return self::optsCategory()[$this->category];
    }

    /**
     * @return bool
     */
    public function isCategoryStudent()
    {
        return $this->category === self::CATEGORY_STUDENT;
    }

    public function setCategoryToStudent()
    {
        $this->category = self::CATEGORY_STUDENT;
    }

    /**
     * @return bool
     */
    public function isCategoryPensioner()
    {
        return $this->category === self::CATEGORY_PENSIONER;
    }

    public function setCategoryToPensioner()
    {
        $this->category = self::CATEGORY_PENSIONER;
    }

    /**
     * @return bool
     */
    public function isCategoryTurist()
    {
        return $this->category === self::CATEGORY_TURIST;
    }

    public function setCategoryToTurist()
    {
        $this->category = self::CATEGORY_TURIST;
    }

    // PKGH IdentityInterface {
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
    }

    public function validateAuthKey($authKey)
    {
    }

    public function validatePassword($password)
    {
        return $this->password === $password;
    }

    public static function findByUsername($username)
    {
        return User::findOne(['username' => $username]);
    }

    public function isAdmin()
    {
        return boolval($this->is_admin);
    }
    // } PKGH IdentityInterface
}
