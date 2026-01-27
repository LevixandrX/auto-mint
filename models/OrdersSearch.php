<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Orders;
use Yii;

/**
 * OrdersSearch represents the model behind the search form of `app\models\Orders`.
 */
class OrdersSearch extends Orders
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'auto_id', 'days'], 'integer'],
            [['start_date', 'status'], 'safe'],
            [['daily_price', 'total_price'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Orders::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'auto_id' => $this->auto_id,
            'start_date' => $this->start_date,
            'days' => $this->days,
            'daily_price' => $this->daily_price,
            'total_price' => $this->total_price,
        ]);

        $query->andFilterWhere(['like', 'status', $this->status]);

        if (!Yii::$app->user->isGuest && !Yii::$app->user->identity->isAdmin()) {
            $query->andFilterWhere([
                'user_id' => Yii::$app->user->identity->id,
            ]);
        }

        return $dataProvider;
    }
}
