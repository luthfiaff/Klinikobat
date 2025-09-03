<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use app\models\Obat;
use app\models\Gudang;
use app\models\Supplier;

/**
 * This is the model class for table "beli_obat_alkes".
 *
 * @property int $id
 * @property string|null $no_faktur
 * @property string|null $tanggal_beli
 * @property string|null $pembayaran_kas
 * @property int|null $gudang_id
 * @property int|null $supplier_id
 * @property string|null $jumlah_barang
 * @property string|null $unit
 * @property string|null $harga_barang
 *
 * @property Gudang $gudang
 * @property Supplier $supplier
 */
class BeliObatAlkes extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'beli_obat_alkes';
    }

    public static function generateKodeId()
    {
        $numericLength = 12;
        $randomNumericPart = random_int(0, pow(10, $numericLength) - 1);
        $formattedNumericPart = str_pad($randomNumericPart, $numericLength, '0', STR_PAD_LEFT);
        return '' . $formattedNumericPart;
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
            $this->no_faktur = self::generateKodeId();
        }
        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'gudang_id', 'supplier_id'], 'default', 'value' => null],
            [['id', 'gudang_id', 'supplier_id'], 'integer'],
            [['no_faktur', 'tanggal_beli', 'pembayaran_kas', 'jumlah_barang'], 'string'],
            [['id'], 'unique'],
            [['gudang_id'], 'exist', 'skipOnError' => true, 'targetClass' => Gudang::class, 'targetAttribute' => ['gudang_id' => 'id']],
            [['supplier_id'], 'exist', 'skipOnError' => true, 'targetClass' => Supplier::class, 'targetAttribute' => ['supplier_id' => 'id']],
            
            [['tanggal_beli'], 'required'],
            [['tanggal_beli'], 'date', 'format' => 'php:Y-m-d'], // Adjust format as needed
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'no_faktur' => 'Nomor Faktur',
            'tanggal_beli' => 'Tanggal Pembelian',
            'pembayaran_kas' => 'Pembayaran Kas',
            'gudang_id' => 'Nama Barang',
            'supplier_id' => 'Nama Supplier (Perusahaan)',
            'jumlah_barang' => 'Jumlah Barang',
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
     * Gets query for [[Supplier]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSupplier()
    {
        return $this->hasOne(Supplier::class, ['id' => 'supplier_id']);
    }

    public function getObatAlkes()
    {
        return $this->hasMany(KartuStok::class, ['obat_alkes_id' => 'id']);
    }

    public static function getGudangg()
    {
        $gudangs = Gudang::find()->all();
    $result = [];
    foreach ($gudangs as $belis) {
        $obats = $belis->getObat()->one();
        if ($obats) {
            $result[$belis->id] = $obats->nama_obat;
        }
    }
    return $result;
        // return ArrayHelper::map(Berobat::find()->all(), 'id', 'pasien_id');
    }

    public static function getSupplierr()
    {
        return ArrayHelper::map(Supplier::find()->all(), 'id', 'nama_perusahaan');
    }

    public static function getKasOptions()
    {
        return [
            'Kas Kecil' => 'Kas Kecil',
            'Kas Besar' => 'Kas Besar',
            // Add other options as needed
        ];

        return $this->render('create', [
            'model' => $model,
            'kasOptions' => $kasOptions,
        ]);
    }
}
