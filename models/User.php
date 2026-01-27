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
            [['full_name'], 'match', 'pattern' => '/^[а-яё\s]+$/iu', 'message' => 'Только кириллица и пробелы'],
            [['username'], 'match', 'pattern' => '/^[a-z0-9]+$/i', 'message' => 'Только латиница и цифры'],
            [['username'], 'string', 'min' => 6, 'max' => 12,
                'tooShort' => 'Логин должен быть от 6 до 12 символов',
                'tooLong' => 'Логин должен быть от 6 до 12 символов',
            ],
            [['password'], 'string', 'min' => 8, 'tooShort' => 'Пароль должен быть минимум 8 символов'],
            [['is_admin'], 'default', 'value' => 0],
            [['username', 'password', 'full_name', 'phone', 'email', 'category', 'password_repetition'], 'required'],
            [['username', 'full_name', 'phone', 'email', 'category', 'password', 'password_repetition'], 'required', 'on' => 'profile'],
            [['category'], 'string'],
            [['is_admin'], 'integer'],
            [['password', 'full_name'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 50],
            [['email'], 'email'],
            [['password_repetition'], 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли должны совпадать'],
            [['category'], 'in', 'range' => array_keys(self::optsCategory())],
            [['username'], 'unique', 'filter' => function($query) {
                if (!$this->isNewRecord) {
                    $query->andWhere(['!=', 'id', $this->id]);
                }
            }],
            [['email'], 'unique', 'filter' => function($query) {
                if (!$this->isNewRecord) {
                    $query->andWhere(['!=', 'id', $this->id]);
                }
            }],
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
            'full_name' => 'ФИО (кириллица, пробелы)',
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

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->password = \Yii::$app->security->generateRandomString();
            }
            return true;
        }
        return false;
    }
    // } PKGH IdentityInterface
}
