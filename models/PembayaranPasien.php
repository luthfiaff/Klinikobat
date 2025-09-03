<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use app\models\ResepObat;

/**
 * This is the model class for table "pembayaran_pasien".
 *
 * @property int $id
 * @property int|null $resep_obat_id
 * @property string|null $uang_berobat
 * @property string|null $pembayaran
 * @property string|null $tanggal_pembayaran
 * @property string|null $keterangan_pembayaran
 * @property string|null $kode_pembayaran
 * @property int|null $dokter_id
 * @property int|null $pasien_id
 * @property int|null $obat_id
 *
 * @property ResepObat $resepObat
 */
class PembayaranPasien extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pembayaran_pasien';
    }

    const STATUS_BELUM_LUNAS = 'Belum Lunas';
    const STATUS_SUDAH_LUNAS = 'Sudah Lunas';
    const STATUS_BELUM_BAYAR = 'Belum Bayar';

    public static function getStatusList()
    {
        return [
            self::STATUS_BELUM_LUNAS => 'Belum Lunas',
            self::STATUS_SUDAH_LUNAS => 'Sudah Lunas',
            self::STATUS_BELUM_BAYAR => 'Belum Bayar',
        ];
    }

    // Method untuk mendapatkan label status
    public function getStatusLabel()
    {
        $list = self::getStatusList();
        return isset($list[$this->keterangan_pembayaran]) ? $list[$this->keterangan_pembayaran] : null;
    }

    public static function generateKodeId()
    {
        // Tentukan panjang dari bagian numerik ID
        $numericLength = 9;

        // Menghasilkan angka acak dengan panjang yang ditentukan
        $randomNumericPart = random_int(0, pow(10, $numericLength) - 1);
        
        // Format angka acak untuk memastikan panjangnya sesuai
        $formattedNumericPart = str_pad($randomNumericPart, $numericLength, '0', STR_PAD_LEFT);

        return 'KDBAYAR' . $formattedNumericPart;
    }

    public static function generateNextId()
    {
        $maxId = (int) self::find()->select('MAX(id)')->scalar();
        return $maxId + 1;
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            // Generate and set the next ID only if it's a new record
            $this->id = self::generateNextId();
            $this->kode_pembayaran = self::generateKodeId();
            $this->pembayaran = str_replace(['.', ','], '', $this->pembayaran);
        }
        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'resep_obat_id'], 'default', 'value' => null],
            [['id', 'resep_obat_id'], 'integer'],
            [['pembayaran', 'tanggal_pembayaran', 'keterangan_pembayaran', 'kode_pembayaran'], 'string'],
            [['id'], 'unique'],
            [['resep_obat_id'], 'exist', 'skipOnError' => true, 'targetClass' => ResepObat::class, 'targetAttribute' => ['resep_obat_id' => 'id']],
            [['pembayaran'], 'number', 'min' => 0, 'message' => 'Harap masukkan angka yang valid'],
            [['tanggal_pembayaran'], 'required'],
            [['tanggal_pembayaran'], 'date', 'format' => 'php:Y-m-d'], // Adjust format as needed
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'resep_obat_id' => 'Kode Resep Obat / Uang Berobat Pasien',
            'pembayaran' => 'Pembayaran',
            'tanggal_pembayaran' => 'Tanggal Pembayaran',
            'keterangan_pembayaran' => 'Keterangan Pembayaran',
            'kode_pembayaran' => 'Kode Pembayaran',
        ];
    }

    public static function getResepObattt()
    {
        return ArrayHelper::map(ResepObat::find()->all(), 'id', 'uang_berobat');
    }

    public static function getResepObatt()
    {
        $resepObat = ResepObat::find()->all();
        $result = [];
        foreach ($resepObat as $item) {
            // Combine custom_id and uang_berobat
            $result[$item->id] = $item->custom_id . ' - ' . $item->uang_berobat;
        }
        return $result;
    }


    /**
     * Gets query for [[ResepObat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResepObat()
    {
        return $this->hasOne(ResepObat::class, ['id' => 'resep_obat_id']);
    }
}
