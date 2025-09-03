<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use app\models\Berobat;
use app\models\Pasien;

/**
 * This is the model class for table "berobat".
 *
 * @property int $id
 * @property int|null $pasien_id
 * @property int|null $nomor_induk_dokter
 * @property string|null $tanggal_berobat
 * @property string|null $keluhan_pasien
 * @property string|null $hasil_diagnosa
 * @property string|null $penatalaksanaan
 *
 * @property Dokter $nomorIndukDokter
 * @property Pasien $pasien
 * @property ResepObat[] $resepObats
 */
class Berobat extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'berobat';
    }

    public static function getPasienn()
    {
        return ArrayHelper::map(Pasien::find()->all(), 'id', 'nama_pasien');
    }

    public static function getDokterr()
    {
        return ArrayHelper::map(Dokter::find()->all(), 'id', 'nama_dokter');
    }

    public static function generateNextId()
    {
        $maxId = (int) self::find()->select('MAX(id)')->scalar();
        return $maxId + 1;
    }

    public static function generateAntrianId()
    {
        // Find the maximum custom ID from the database
            $maxKodeId = self::find()
            ->select('MAX(kode_antrian)')
            ->scalar();

        // Extract the numeric part of the ID and increment it
        if ($maxKodeId) {
            // Remove the prefix 'Kode#' and convert the remaining part to an integer
            $numericPart = (int) substr($maxKodeId, 7); // Length of 'custom#' is 7
        } else {
            $numericPart = 0;
        }

        // Increment and format the numeric part
        $nextNumericPart = str_pad($numericPart + 1, 3, '0', STR_PAD_LEFT); // Length of 3; adjust as needed

        return 'KA-RS#' . $nextNumericPart;
    }

    public function beforeSave($insert)
    {
        if ($insert) {
            // Generate and set the next ID only if it's a new record
            $this->id = self::generateNextId();
            $this->kode_antrian = self::generateAntrianId();
        }
        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            
            [['id', 'pasien_id', 'nomor_induk_dokter'], 'default', 'value' => null],
            [['id', 'pasien_id', 'nomor_induk_dokter'], 'integer'],
            [['tanggal_berobat', 'keluhan_pasien', 'hasil_diagnosa', 'penatalaksanaan', 'kode_antrian'], 'string'],
            [['id'], 'unique'],
            [['nomor_induk_dokter'], 'exist', 'skipOnError' => true, 'targetClass' => Dokter::class, 'targetAttribute' => ['nomor_induk_dokter' => 'id']],
            [['pasien_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pasien::class, 'targetAttribute' => ['pasien_id' => 'id']],

            [['tanggal_berobat'], 'required'],
            [['tanggal_berobat'], 'date', 'format' => 'php:Y-m-d'], // Adjust format as needed

            [['penatalaksanaan'], 'safe'],
        ];
    }

    public static function getPenatalaksanaanOptions()
    {
        return [
            'Tindakan Diagnostik' => 'Tindakan Diagnostik',
            'Tindakan Observasi' => 'Tindakan Observasi',
            'Pemeriksaan Fisik' => 'Pemeriksaan Fisik',
            'Tindakan Terapeutik' => 'Tindakan Terapeutik',
            'Tindakan Edukatif/Mengajarkan' => 'Tindakan Edukatif/Mengajarkan',
            'Tindakan Merujuk Interpenden' => 'Tindakan Merujuk Interpenden',
            'Tindakan Merujuk Dependen' => 'Tindakan Merujuk Dependen',
            // Add other options as needed
        ];

        return $this->render('create', [
            'model' => $model,
            'penatalaksanaanOptions' => $penatalaksanaanOptions,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID Berobat',
            'kode_antrian' => 'Kode Antrian',
            'pasien_id' => 'Pasien ID',
            'nomor_induk_dokter' => 'Nomor Induk Dokter',
            'tanggal_berobat' => 'Tanggal Berobat',
            'keluhan_pasien' => 'Keluhan Pasien',
            'hasil_diagnosa' => 'Hasil Diagnosa',
            'penatalaksanaan' => 'Penatalaksanaan',
        ];
    }

    /**
     * Gets query for [[NomorIndukDokter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNomorIndukDokter()
    {
        return $this->hasOne(Dokter::class, ['id' => 'nomor_induk_dokter']);
    }

    /**
     * Gets query for [[Pasien]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPasien()
    {
        return $this->hasOne(Pasien::class, ['id' => 'pasien_id']);
    }
    
    public function getDokter()
    {
        return $this->hasOne(Dokter::class, ['id' => 'nomor_induk_dokter']);
    }

    /**
     * Gets query for [[ResepObats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResepObats()
    {
        return $this->hasMany(ResepObat::class, ['berobat_id' => 'id']);
    }
}
