<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "autos".
 *
 * @property int $id
 * @property string $brand
 * @property string $model
 * @property string $class
 * @property string $year
 * @property float $price_per_day
 *
 * @property Orders[] $orders
 */
class Autos extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const CLASS_EKONOM = 'эконом';
    const CLASS_STANDART = 'стандарт';
    const CLASS_LUKS = 'люкс';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'autos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['brand', 'model', 'class', 'year', 'price_per_day'], 'required'],
            [['class'], 'string'],
            [['year'], 'integer', 'min' => 1900, 'max' => 2026],
            [['price_per_day'], 'number', 'min' => 0],
            [['brand', 'model'], 'string', 'max' => 100],
            ['class', 'in', 'range' => array_keys(self::optsClass())],
            ['brand', 'in', 'range' => array_keys(self::optsBrand())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'brand' => 'Марка',
            'model' => 'Модель',
            'class' => 'Класс',
            'year' => 'Год выпуска',
            'price_per_day' => 'Цена аренды за сутки',
        ];
    }

    /**
     * Gets query for [[Orders]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Orders::class, ['auto_id' => 'id']);
    }


    /**
     * column class ENUM value labels
     * @return string[]
     */
    public static function optsClass()
    {
        return [
            self::CLASS_EKONOM => 'Эконом',
            self::CLASS_STANDART => 'Стандарт',
            self::CLASS_LUKS => 'Люкс',
        ];
    }

    /**
     * Список марок автомобилей
     * @return string[]
     */
    public static function optsBrand()
    {
        return [
            'Toyota' => 'Toyota',
            'BMW' => 'BMW',
            'Mercedes-Benz' => 'Mercedes-Benz',
            'Audi' => 'Audi',
            'Volkswagen' => 'Volkswagen',
            'Lada' => 'Lada',
            'Hyundai' => 'Hyundai',
            'Kia' => 'Kia',
            'Nissan' => 'Nissan',
            'Ford' => 'Ford',
        ];
    }

    /**
     * @return string
     */
    public function displayClass()
    {
        return self::optsClass()[$this->class];
    }

    /**
     * @return bool
     */
    public function isClassEkonom()
    {
        return $this->class === self::CLASS_EKONOM;
    }

    public function setClassToEkonom()
    {
        $this->class = self::CLASS_EKONOM;
    }

    /**
     * @return bool
     */
    public function isClassStandart()
    {
        return $this->class === self::CLASS_STANDART;
    }

    public function setClassToStandart()
    {
        $this->class = self::CLASS_STANDART;
    }

    /**
     * @return bool
     */
    public function isClassLuks()
    {
        return $this->class === self::CLASS_LUKS;
    }

    public function setClassToLuks()
    {
        $this->class = self::CLASS_LUKS;
    }
}
