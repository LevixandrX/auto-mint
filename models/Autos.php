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
            [['year'], 'safe'],
            [['price_per_day'], 'number'],
            [['brand', 'model'], 'string', 'max' => 100],
            ['class', 'in', 'range' => array_keys(self::optsClass())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'brand' => 'Brand',
            'model' => 'Model',
            'class' => 'Class',
            'year' => 'Year',
            'price_per_day' => 'Price Per Day',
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
            self::CLASS_EKONOM => 'эконом',
            self::CLASS_STANDART => 'стандарт',
            self::CLASS_LUKS => 'люкс',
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
