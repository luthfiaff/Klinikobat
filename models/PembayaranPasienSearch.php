<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\PembayaranPasien;

/**
 * PembayaranPasienSearch represents the model behind the search form of `app\models\PembayaranPasien`.
 */
class PembayaranPasienSearch extends PembayaranPasien
{
    public $keterangan_pembayaran_filter;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'resep_obat_id'], 'integer'],
            [['pembayaran', 'tanggal_pembayaran', 'keterangan_pembayaran', 'kode_pembayaran', 'keterangan_pembayaran_filter'], 'safe'],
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
        $query = PembayaranPasien::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'resep_obat_id' => $this->resep_obat_id,
        ]);

        $query->andFilterWhere(['ilike', 'pembayaran', $this->pembayaran])
            ->andFilterWhere(['ilike', 'tanggal_pembayaran', $this->tanggal_pembayaran])
            ->andFilterWhere(['ilike', 'keterangan_pembayaran', $this->keterangan_pembayaran_filter])
            ->andFilterWhere(['ilike', 'kode_pembayaran', $this->kode_pembayaran]);

        return $dataProvider;
    }

    public function getKeteranganOptions()
    {
        return [
            '' => 'Semua', // Pilihan default
            'Sudah Lunas' => 'Sudah Lunas',
            'Belum Lunas' => 'Belum Lunas',
            'Belum Bayar' => 'Belum Bayar',
        ];
    }
}
