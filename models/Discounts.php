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
            [['user_category', 'car_class'], 'default', 'value' => null],
            [['user_category', 'car_class'], 'string'],
            [['percent'], 'required'],
            [['percent'], 'integer'],
            ['user_category', 'in', 'range' => array_keys(self::optsUserCategory())],
            ['car_class', 'in', 'range' => array_keys(self::optsCarClass())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_category' => 'User Category',
            'car_class' => 'Car Class',
            'percent' => 'Percent',
        ];
    }


    /**
     * column user_category ENUM value labels
     * @return string[]
     */
    public static function optsUserCategory()
    {
        return [
            self::USER_CATEGORY_STUDENT => 'студент',
            self::USER_CATEGORY_PENSIONER => 'пенсионер',
            self::USER_CATEGORY_TURIST => 'турист',
        ];
    }

    /**
     * column car_class ENUM value labels
     * @return string[]
     */
    public static function optsCarClass()
    {
        return [
            self::CAR_CLASS_EKONOM => 'эконом',
            self::CAR_CLASS_STANDART => 'стандарт',
            self::CAR_CLASS_LUKS => 'люкс',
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
