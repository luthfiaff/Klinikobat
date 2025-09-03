<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\BeliObatAlkes;

/**
 * BeliObatAlkesSearch represents the model behind the search form of `app\models\BeliObatAlkes`.
 */
class BeliObatAlkesSearch extends BeliObatAlkes
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'gudang_id', 'supplier_id'], 'integer'],
            [['no_faktur', 'tanggal_beli', 'pembayaran_kas', 'jumlah_barang',], 'safe'],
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
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = BeliObatAlkes::find()->with('gudang.obat');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'gudang_id' => $this->gudang_id,
            'supplier_id' => $this->supplier_id,
        ]);

        $query->andFilterWhere(['ilike', 'no_faktur', $this->no_faktur])
            ->andFilterWhere(['ilike', 'tanggal_beli', $this->tanggal_beli])
            ->andFilterWhere(['ilike', 'pembayaran_kas', $this->pembayaran_kas])
            ->andFilterWhere(['ilike', 'jumlah_barang', $this->jumlah_barang]);

        return $dataProvider;
    }
}
