<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use app\models\Obat;
use app\models\Karyawan;
use app\models\Supplier;

/**
 * This is the model class for table "gudang".
 *
 * @property int $id
 * @property string|null $kode_barang
 * @property int|null $obat_id
 * @property string|null $jumlah_barang
 * @property string|null $unit
 * @property string|null $harga_barang
 *
 * @property Obat $obat
 */
class Gudang extends ActiveRecord
{
    public $sub_total;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'gudang';
    }

    public static function generateKodeId()
    {
        $numericLength = 6;
        $randomNumericPart = random_int(0, pow(10, $numericLength) - 1);
        $formattedNumericPart = str_pad($randomNumericPart, $numericLength, '0', STR_PAD_LEFT);
        return 'KDBRG' . $formattedNumericPart;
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
            $this->kode_barang = self::generateKodeId();
        }
        return parent::beforeSave($insert);
    }

    public static function getObatt()
    {
        return ArrayHelper::map(Obat::find()->all(), 'id', 'nama_obat');
    }

    public static function getKaryawann()
    {
        $karyawan = Karyawan::find()->all();
        $result = [];
        foreach ($karyawan as $item) {
            // Combine custom_id and uang_berobat
            $result[$item->id] = $item->nama_karyawan . ' | ' . $item->penugasan;
        }
        return $result;
    }

    public static function getSupplierr()
    {
        return ArrayHelper::map(Supplier::find()->all(), 'id', 'nama_perusahaan');
    }

    public static function getUnitOptions()
    {
        return [
            'PAK' => 'PAK',
            'DUS' => 'DUS',
            'BUAH' => 'BUAH',
            'ML' => 'ML',
            'BOX' => 'BOX',
            'LUSIN' => 'LUSIN',
            'RIM' => 'RIM',
            'ROL' => 'ROL',
            'PASANG' => 'PASANG',
            'SET' => 'SET',
            'CM' => 'CM',
            'SACHET' => 'SACHET',
            'LTR' => 'LTR',
            'METER' => 'METER',
            'TABUNG' => 'TABUNG',
            // Add other options as needed
        ];
    }

    public function getSubTotal()
    {
        return $this->jumlah_barang * $this->harga_barang;
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'obat_id', 'karyawan_id', 'supplier_id'], 'default', 'value' => null],
            [['id', 'obat_id', 'karyawan_id', 'supplier_id'], 'integer'],
            [['kode_barang', 'jumlah_barang', 'unit', 'harga_barang'], 'string'],
            // Ensure `sub_total` is a string and optionally has length constraints
            [['sub_total'], 'string', 'max' => 255],
            [['id'], 'unique'],
            [['obat_id'], 'exist', 'skipOnError' => true, 'targetClass' => Obat::class, 'targetAttribute' => ['obat_id' => 'id']],
            [['karyawan_id'], 'exist', 'skipOnError' => true, 'targetClass' => Karyawan::class, 'targetAttribute' => ['karyawan_id' => 'id']],
            [['supplier_id'], 'exist', 'skipOnError' => true, 'targetClass' => Supplier::class, 'targetAttribute' => ['supplier_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID Barang',
            'kode_barang' => 'Kode Barang',
            'obat_id' => 'Nama Barang',
            'jumlah_barang' => 'Jumlah Barang',
            'unit' => 'Unit (PCS)',
            'harga_barang' => 'Harga Barang',
            'sub_total' => 'Total Harga Barang',
            'karyawan_id' => 'Karyawan Yang Bertanggung Jawab',
            'supplier_id' => 'Nama Supplier (Perusahaan)'
        ];
    }

    /**
     * Gets query for [[Obat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getObat()
    {
        return $this->hasOne(Obat::class, ['id' => 'obat_id']);
    }

    public function getKaryawan()
    {
        return $this->hasOne(Obat::class, ['id' => 'karyawan_id']);
    }

    public function getSupplier()
    {
        return $this->hasOne(Obat::class, ['id' => 'supplier_id']);
    }

    public function getSuppliers()
    {
        return $this->hasMany(KartuStok::class, BeliObatAlkes::class, ['supplier_id' => 'id']);
    }
}
