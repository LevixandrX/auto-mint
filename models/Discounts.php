<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "discounts".
 *
 * @property int $id
 * @property string|null $user_category
 * @property string|null $car_class
 * @property int $percent
 */
class Discounts extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const USER_CATEGORY_STUDENT = 'студент';
    const USER_CATEGORY_PENSIONER = 'пенсионер';
    const USER_CATEGORY_TURIST = 'турист';
    const CAR_CLASS_EKONOM = 'эконом';
    const CAR_CLASS_STANDART = 'стандарт';
    const CAR_CLASS_LUKS = 'люкс';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'discounts';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['percent'], 'required'],
            [['percent'], 'integer', 'min' => 0, 'max' => 100],
            [['user_category', 'car_class'], 'string'],
            ['user_category', 'in', 'range' => array_keys(self::optsUserCategory()), 'skipOnEmpty' => true],
            ['car_class', 'in', 'range' => array_keys(self::optsCarClass()), 'skipOnEmpty' => true],
            [['percent'], 'validateDiscount'],
        ];
    }
    
    public function validateDiscount($attribute, $params)
    {
        $userCategoryEmpty = empty($this->user_category) || $this->user_category === '';
        $carClassEmpty = empty($this->car_class) || $this->car_class === '';
        
        if ($userCategoryEmpty && $carClassEmpty) {
            $this->addError('user_category', 'Необходимо указать хотя бы категорию пользователя или класс автомобиля');
            $this->addError('car_class', 'Необходимо указать хотя бы категорию пользователя или класс автомобиля');
        }
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Конвертируем пустые строки в NULL для ENUM полей
            if ($this->user_category === '') {
                $this->user_category = null;
            }
            if ($this->car_class === '') {
                $this->car_class = null;
            }
            return true;
        }
        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_category' => 'Категория пользователя',
            'car_class' => 'Класс автомобиля',
            'percent' => 'Процент скидки',
        ];
    }


    /**
     * column user_category ENUM value labels
     * @return string[]
     */
    public static function optsUserCategory()
    {
        return [
            self::USER_CATEGORY_STUDENT => 'Студент',
            self::USER_CATEGORY_PENSIONER => 'Пенсионер',
            self::USER_CATEGORY_TURIST => 'Турист',
        ];
    }

    /**
     * column car_class ENUM value labels
     * @return string[]
     */
    public static function optsCarClass()
    {
        return [
            self::CAR_CLASS_EKONOM => 'Эконом',
            self::CAR_CLASS_STANDART => 'Стандарт',
            self::CAR_CLASS_LUKS => 'Люкс',
        ];
    }

    /**
     * @return string
     */
    public function displayUserCategory()
    {
        return self::optsUserCategory()[$this->user_category];
    }

    /**
     * @return bool
     */
    public function isUserCategoryStudent()
    {
        return $this->user_category === self::USER_CATEGORY_STUDENT;
    }

    public function setUserCategoryToStudent()
    {
        $this->user_category = self::USER_CATEGORY_STUDENT;
    }

    /**
     * @return bool
     */
    public function isUserCategoryPensioner()
    {
        return $this->user_category === self::USER_CATEGORY_PENSIONER;
    }

    public function setUserCategoryToPensioner()
    {
        $this->user_category = self::USER_CATEGORY_PENSIONER;
    }

    /**
     * @return bool
     */
    public function isUserCategoryTurist()
    {
        return $this->user_category === self::USER_CATEGORY_TURIST;
    }

    public function setUserCategoryToTurist()
    {
        $this->user_category = self::USER_CATEGORY_TURIST;
    }

    /**
     * @return string
     */
    public function displayCarClass()
    {
        return self::optsCarClass()[$this->car_class];
    }

    /**
     * @return bool
     */
    public function isCarClassEkonom()
    {
        return $this->car_class === self::CAR_CLASS_EKONOM;
    }

    public function setCarClassToEkonom()
    {
        $this->car_class = self::CAR_CLASS_EKONOM;
    }

    /**
     * @return bool
     */
    public function isCarClassStandart()
    {
        return $this->car_class === self::CAR_CLASS_STANDART;
    }

    public function setCarClassToStandart()
    {
        $this->car_class = self::CAR_CLASS_STANDART;
    }

    /**
     * @return bool
     */
    public function isCarClassLuks()
    {
        return $this->car_class === self::CAR_CLASS_LUKS;
    }

    public function setCarClassToLuks()
    {
        $this->car_class = self::CAR_CLASS_LUKS;
    }
}
