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
    const STATUS_SOZDANA = 'Создана';
    const STATUS_PODTVERZDENA = 'Подтверждена';
    const STATUS_ZAVERSENA = 'Завершена';
    const STATUS_OTMENENA = 'Отменена';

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
            [['status'], 'default', 'value' => 'Создана'],
            [['user_id', 'auto_id', 'start_date', 'days'], 'required'],
            [['user_id', 'auto_id', 'days'], 'integer'],
            [['start_date'], 'safe'],
            [['start_date'], 'date', 'format' => 'php:d.m.Y'],
            [['start_date'], 'validateDate'],
            [['daily_price', 'total_price'], 'number'],
            [['status'], 'string'],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['auto_id'], 'exist', 'skipOnError' => true, 'targetClass' => Autos::class, 'targetAttribute' => ['auto_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function validateDate($attribute, $params)
    {
        if (!preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $this->start_date)) {
            $this->addError($attribute, 'Неверный формат даты.');
            return;
        }

        $date = \DateTime::createFromFormat('d.m.Y', $this->start_date);
        if (!$date) {
            $this->addError($attribute, 'Неверная дата.');
            return;
        }

        // сравнение дат
        $today = new \DateTime('today');
        if ($date < $today) {
            $this->addError($attribute, 'Нельзя выбирать прошедшую дату.');
        }
    }

    public function afterFind()
    {
        parent::afterFind();
        // Конвертируем дату из YYYY-MM-DD в ДД.ММ.ГГГГ для отображения
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $this->start_date, $matches)) {
            $this->start_date = $matches[3] . '.' . $matches[2] . '.' . $matches[1];
        }
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Конвертируем дату из ДД.ММ.ГГГГ в YYYY-MM-DD
            if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $this->start_date, $matches)) {
                $this->start_date = $matches[3] . '-' . $matches[2] . '-' . $matches[1];
            }
            
            // Автоматически рассчитываем цены перед сохранением
            $auto = Autos::findOne($this->auto_id);
            $user = User::findOne($this->user_id);
            
            if ($auto && $user) {
                $basePrice = $auto->price_per_day;
                $discountPercent = 0;
                
                $discount = Discounts::find()
                    ->where(['or',
                        ['user_category' => $user->category],
                        ['car_class' => $auto->class],
                        ['and', ['user_category' => $user->category], ['car_class' => $auto->class]]
                    ])
                    ->orderBy(['percent' => SORT_DESC])
                    ->one();
                
                if ($discount) {
                    $discountPercent = $discount->percent;
                }
                
                $this->daily_price = $basePrice * (1 - $discountPercent / 100);
                $this->total_price = $this->daily_price * $this->days;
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
            'user_id' => 'Пользователь',
            'auto_id' => 'Автомобиль',
            'start_date' => 'Дата аренды',
            'days' => 'Количество дней аренды',
            'daily_price' => 'Цена аренды за сутки',
            'total_price' => 'Итоговая сумма',
            'status' => 'Статус',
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
            self::STATUS_SOZDANA => 'Создана',
            self::STATUS_PODTVERZDENA => 'Подтверждена',
            self::STATUS_ZAVERSENA => 'Завершена',
            self::STATUS_OTMENENA => 'Отменена',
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

    /**
     * Получить цену за сутки с учетом скидки
     * @return float
     */
    public function getPriceWithDiscount()
    {
        if (!$this->auto || !$this->user) {
            return $this->daily_price ?? 0;
        }

        $basePrice = $this->auto->price_per_day;
        $discountPercent = 0;

        // Ищем скидку по категории пользователя и классу автомобиля
        $discount = Discounts::find()
            ->where(['or',
                ['user_category' => $this->user->category],
                ['car_class' => $this->auto->class],
                ['and', ['user_category' => $this->user->category], ['car_class' => $this->auto->class]]
            ])
            ->orderBy(['percent' => SORT_DESC])
            ->one();

        if ($discount) {
            $discountPercent = $discount->percent;
        }

        return $basePrice * (1 - $discountPercent / 100);
    }

    /**
     * Получить базовую цену без скидки
     * @return float
     */
    public function getBasePrice()
    {
        return $this->auto ? $this->auto->price_per_day : 0;
    }

    /**
     * Есть ли скидка
     * @return bool
     */
    public function hasDiscount()
    {
        return $this->getPriceWithDiscount() < $this->getBasePrice();
    }
}
