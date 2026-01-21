<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orders".
 *
 * @property int $id
 * @property int $user_id
 * @property int $auto_id
 * @property string $start_date
 * @property int $days
 * @property float $daily_price
 * @property float $total_price
 * @property string $status
 *
 * @property Autos $auto
 * @property Reports $reports
 * @property User $user
 */
class Orders extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_SOZDANA = 'создана';
    const STATUS_PODTVERZDENA = 'подтверждена';
    const STATUS_ZAVERSENA = 'завершена';
    const STATUS_OTMENENA = 'отменена';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orders';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 'создана'],
            [['user_id', 'auto_id', 'start_date', 'days', 'daily_price', 'total_price'], 'required'],
            [['user_id', 'auto_id', 'days'], 'integer'],
            [['start_date'], 'safe'],
            [['daily_price', 'total_price'], 'number'],
            [['status'], 'string'],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['auto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Autos::class, 'targetAttribute' => ['auto_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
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
            'auto_id' => 'Auto ID',
            'start_date' => 'Start Date',
            'days' => 'Days',
            'daily_price' => 'Daily Price',
            'total_price' => 'Total Price',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Auto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuto()
    {
        return $this->hasOne(Autos::class, ['id' => 'auto_id']);
    }

    /**
     * Gets query for [[Reports]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReports()
    {
        return $this->hasOne(Reports::class, ['order_id' => 'id']);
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


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_SOZDANA => 'создана',
            self::STATUS_PODTVERZDENA => 'подтверждена',
            self::STATUS_ZAVERSENA => 'завершена',
            self::STATUS_OTMENENA => 'отменена',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusSozdana()
    {
        return $this->status === self::STATUS_SOZDANA;
    }

    public function setStatusToSozdana()
    {
        $this->status = self::STATUS_SOZDANA;
    }

    /**
     * @return bool
     */
    public function isStatusPodtverzdena()
    {
        return $this->status === self::STATUS_PODTVERZDENA;
    }

    public function setStatusToPodtverzdena()
    {
        $this->status = self::STATUS_PODTVERZDENA;
    }

    /**
     * @return bool
     */
    public function isStatusZaversena()
    {
        return $this->status === self::STATUS_ZAVERSENA;
    }

    public function setStatusToZaversena()
    {
        $this->status = self::STATUS_ZAVERSENA;
    }

    /**
     * @return bool
     */
    public function isStatusOtmenena()
    {
        return $this->status === self::STATUS_OTMENENA;
    }

    public function setStatusToOtmenena()
    {
        $this->status = self::STATUS_OTMENENA;
    }
}
