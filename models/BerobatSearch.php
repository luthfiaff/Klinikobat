<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Berobat;

/**
 * BerobatSearch represents the model behind the search form of `app\models\Berobat`.
 */
class BerobatSearch extends Berobat
{
    public $nama_pasien;
    public $nama_dokter;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'pasien_id', 'nomor_induk_dokter'], 'integer'],
            [['kode_antrian', 'tanggal_berobat', 'keluhan_pasien', 'hasil_diagnosa', 'penatalaksanaan', 'nama_pasien', 'nama_dokter'], 'safe'],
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

    public static function getPasienn()
    {
        return ArrayHelper::map(Pasien::find()->all(), 'id', 'nama_pasien');
    }

    public static function getDokterr()
    {
        return ArrayHelper::map(Dokter::find()->all(), 'id', 'nama_dokter');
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
        $query = Berobat::find()->joinWith('pasien', 'dokter'); // Join with Pasien model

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
            'nomor_induk_dokter' => $this->nomor_induk_dokter,
        ]);

        $query->andFilterWhere(['ilike', 'kode_antrian', $this->kode_antrian])
            ->andFilterWhere(['ilike', 'tanggal_berobat', $this->tanggal_berobat])
            ->andFilterWhere(['ilike', 'keluhan_pasien', $this->keluhan_pasien])
            ->andFilterWhere(['ilike', 'hasil_diagnosa', $this->hasil_diagnosa])
            ->andFilterWhere(['ilike', 'penatalaksanaan', $this->penatalaksanaan])
            ->andFilterWhere(['like', 'pasien.nama_pasien', $this->nama_pasien])
            ->andFilterWhere(['like', 'dokter.nama_dokter', $this->nama_dokter]);

        return $dataProvider;
    }
}
