<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ResepObat;

/**
 * ResepObatSearch represents the model behind the search form of `app\models\ResepObat`.
 */
class ResepObatSearch extends ResepObat
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'berobat_id', 'obat_id'], 'integer'],
            [['keterangan_resep'], 'safe'],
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
        $query = ResepObat::find()->joinWith('obat', 'berobat');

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
            'berobat_id' => $this->berobat_id,
            'obat_id' => $this->obat_id,
        ]);

        $query->andFilterWhere(['ilike', 'custom_id', $this->custom_id])
            ->andFilterWhere(['ilike', 'keterangan_resep', $this->keterangan_resep])
            ->andFilterWhere(['ilike', 'uang_berobat', $this->uang_berobat]);

        return $dataProvider;
    }
}
