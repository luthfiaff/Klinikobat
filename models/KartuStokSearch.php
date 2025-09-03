<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\KartuStok;

/**
 * KartuStokSearch represents the model behind the search form of `app\models\KartuStok`.
 */
class KartuStokSearch extends KartuStok
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'gudang_id', 'obat_alkes_id'], 'integer'],
            [['kode_stok_barang', 'deskripsi', 'tanggal_masuk', 'tanggal_keluar', 'jumlah_masuk', 'jumlah_keluar', 'jumlah_stok', 'catatan'], 'safe'],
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
        $query = KartuStok::find();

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
            'obat_alkes_id' => $this->obat_alkes_id,
        ]);

        $query->andFilterWhere(['ilike', 'kode_stok_barang', $this->kode_stok_barang])
            ->andFilterWhere(['ilike', 'deskripsi', $this->deskripsi])
            ->andFilterWhere(['ilike', 'tanggal_masuk', $this->tanggal_masuk])
            ->andFilterWhere(['ilike', 'tanggal_keluar', $this->tanggal_keluar])
            ->andFilterWhere(['ilike', 'jumlah_masuk', $this->jumlah_masuk])
            ->andFilterWhere(['ilike', 'jumlah_keluar', $this->jumlah_keluar])
            ->andFilterWhere(['ilike', 'jumlah_stok', $this->jumlah_stok])
            ->andFilterWhere(['ilike', 'catatan', $this->catatan]);

        return $dataProvider;
    }
}
