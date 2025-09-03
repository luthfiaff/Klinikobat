<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use app\models\Berobat;
use app\models\Pasien;
use app\models\ResepObat;
use app\models\Obat;

/**
 * This is the model class for table "resep_obat".
 *
 * @property int $id
 * @property int|null $berobat_id
 * @property int|null $obat_id
 * @property string|null $keterangan_resep
 *
 * @property Berobat $berobat
 * @property Obat $obat
 */
class ResepObat extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resep_obat';
    }

    public static function getBerobatt()
    {
        $berobats = Berobat::find()->all();
    $result = [];
    foreach ($berobats as $berobat) {
        $pasien = $berobat->getPasien()->one();
        if ($pasien) {
            $result[$berobat->id] = $pasien->nama_pasien;
        }
    }
    return $result;
        // return ArrayHelper::map(Berobat::find()->all(), 'id', 'pasien_id');
    }

    public static function getPasienn()
    {
        return ArrayHelper::map(Pasien::find()->all(), 'id', 'nama_pasien');
    }

    public static function getDokterr()
    {
        return ArrayHelper::map(Dokter::find()->all(), 'id', 'nama_dokter');
    }

    public static function getObatt()
    {
        return ArrayHelper::map(Obat::find()->all(), 'id', 'nama_obat');
    }

    public static function generateCustomId()
    {
        // Find the maximum custom ID from the database
            $maxCustomId = self::find()
            ->select('MAX(custom_id)')
            ->scalar();

        // Extract the numeric part of the ID and increment it
        if ($maxCustomId) {
            // Remove the prefix 'custom#' and convert the remaining part to an integer
            $numericPart = (int) substr($maxCustomId, 7); // Length of 'custom#' is 7
        } else {
            $numericPart = 0;
        }

        // Increment and format the numeric part
        $nextNumericPart = str_pad($numericPart + 1, 4, '0', STR_PAD_LEFT); // Length of 3; adjust as needed

        return 'RS-RoD# ' . $nextNumericPart;
    }

    public static function generateNextId()
    {
        $maxId = (int) self::find()->select('MAX(id)')->scalar();
        return $maxId + 1;
    }

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            // Generate and set the custom ID only if it's a new record
            $this->id = self::generateNextId();
            $this->custom_id = self::generateCustomId();
            $this->uang_berobat = str_replace(['.', ','], '', $this->uang_berobat);
        }

        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'berobat_id', 'obat_id'], 'default', 'value' => null],
            [['id', 'berobat_id', 'obat_id'], 'integer'],
            [['keterangan_resep'], 'string'],
            [['custom_id'], 'string'],
            [['uang_berobat'], 'string'],
            ['uang_berobat', 'number', 'min' => 0, 'message' => 'Harap masukkan angka yang valid'],
            [['berobat_id'], 'exist', 'skipOnError' => true, 'targetClass' => Berobat::class, 'targetAttribute' => ['berobat_id' => 'id']],
            [['obat_id'], 'exist', 'skipOnError' => true, 'targetClass' => Obat::class, 'targetAttribute' => ['obat_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID Resep Obat',
            'custom_id' => 'Nomor (Berobat Pasien)',
            'berobat_id' => 'ID Berobat Pasien',
            'obat_id' => 'ID Obat',
            'keterangan_resep' => 'Keterangan Resep Dokter',
            'uang_berobat' => 'Pembayaran Pengobatan'
        ];
    }

    /**
     * Gets query for [[Berobat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBerobat()
    {
        return $this->hasOne(Berobat::class, ['id' => 'berobat_id']);
    }

    public function getPasien()
    {
        return $this->getBerobat()->getPasien();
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

    public function getResepObat()
    {
        return $this->hasMany(ResepObat::class, ['resep_obat_id' => 'id']);
    }
}
