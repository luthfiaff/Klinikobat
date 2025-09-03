<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use app\models\Obat;
use app\models\Gudang;
use app\models\BeliObatAlkes;

/**
 * This is the model class for table "kartu_stok".
 *
 * @property int $id
 * @property string|null $kode_stok_barang
 * @property int|null $gudang_id
 * @property string|null $deskripsi
 * @property string|null $tanggal_masuk
 * @property string|null $tanggal_keluar
 * @property string|null $jumlah_masuk
 * @property string|null $jumlah_keluar
 * @property string|null $jumlah_stok
 * @property string|null $catatan
 * @property int|null $beli_obat_alkes_id
 *
 * @property Gudang $gudang
 * @property BeliObatAlkes $id0
 */
class KartuStok extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kartu_stok';
    }

    public static function generateKodeId()
    {
        $numericLength = 8;
        $randomNumericPart = random_int(0, pow(10, $numericLength) - 1);
        $formattedNumericPart = str_pad($randomNumericPart, $numericLength, '0', STR_PAD_LEFT);
        return 'STK' . $formattedNumericPart;
    }

    public static function generateNextId()
    {
        $maxId = (int) self::find()->select('MAX(id)')->scalar();
        return $maxId + 1;
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            $this->id = self::generateNextId();
            $this->kode_stok_barang = self::generateKodeId();
        }
        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'gudang_id', 'obat_alkes_id'], 'default', 'value' => null],
            [['id', 'gudang_id', 'obat_alkes_id'], 'integer'],
            [['kode_stok_barang', 'deskripsi', 'tanggal_masuk', 'tanggal_keluar', 'jumlah_masuk', 'jumlah_keluar', 'jumlah_stok', 'catatan'], 'string'],
            [['id'], 'unique'],
            [['jumlah_stok'], 'string', 'max' => 255],

            [['tanggal_masuk'], 'required'],
            [['tanggal_masuk'], 'date', 'format' => 'php:Y-m-d'], // Adjust format as needed

            [['tanggal_keluar'], 'required'],
            [['tanggal_keluar'], 'date', 'format' => 'php:Y-m-d'], // Adjust format as needed

            [['obat_alkes_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeliObatAlkes::class, 'targetAttribute' => ['obat_alkes_id' => 'id']],
            [['gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::class, 'targetAttribute' => ['gudang_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID Stok Barang',
            'kode_stok_barang' => 'Kode Stok Barang',
            'gudang_id' => 'Gudang Barang (Jumlah)',
            'deskripsi' => 'Deskripsi Barang',
            'tanggal_masuk' => 'Tanggal Masuk',
            'tanggal_keluar' => 'Tanggal Keluar',
            'jumlah_masuk' => 'Jumlah Masuk',
            'jumlah_keluar' => 'Jumlah Keluar',
            'jumlah_stok' => 'Jumlah Stok (Saat Ini)',
            'catatan' => 'Catatan',
            'obat_alkes_id' => 'Pembelian Barang (Jumlah)',
        ];
    }

    /**
     * Gets query for [[Gudang]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGudang()
    {
        return $this->hasOne(Gudang::class, ['id' => 'gudang_id']);
    }

    /**
     * Gets query for [[Id0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBeliObatalkes()
    {
        return $this->hasOne(BeliObatAlkes::class, ['id' => 'obat_alkes_id']);
    }
    
    public static function getGudangg()
    {
        $gudangs = Gudang::find()->all();
        $result = [];

        foreach ($gudangs as $gudang) {
            $obat = $gudang->getObat()->one();

            if ($obat) {
                $jumlahBarang = $gudang->jumlah_barang;
                $result[$gudang->id] = $obat->nama_obat . ' (' . $jumlahBarang . ')';
            } else {
                $result[$gudang->id] = 'No Obat found';
            }
        }

        return $result;
    }

    public static function getBeliObatalkess()
    {
        // Eager load Gudang and Obat to reduce the number of queries
        $obatalkess = BeliObatAlkes::find()
            ->with('gudang.obat') // Ensure that this is the correct syntax for your ORM
            ->all();

        $result = [];
        
        foreach ($obatalkess as $obatalkes) {
            $gudang = $obatalkes->gudang;
            if ($gudang !== null) {
                $obat = $gudang->obat;
                if ($obat !== null) {
                    $jumlahBarang = $obatalkes->jumlah_barang;
                    $result[$obatalkes->id] = $obat->nama_obat . ' (' . $jumlahBarang . ')';
                } else {
                    $result[$obatalkes->id] = 'No Obat found';
                }
            } else {
                $result[$obatalkes->id] = 'No Gudang found';
            }
        }

        return $result;
    }

    public function getJumlahStok()
    {
        return $this->jumlah_masuk - $this->jumlah_keluar;
    }

}
