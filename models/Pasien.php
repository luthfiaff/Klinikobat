<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "pasien".
 *
 * @property int $id
 * @property string|null $nama_pasien
 * @property string|null $ktp
 * @property string|null $jenis_kelamin
 * @property string|null $agama
 * @property string|null $alamat
 * @property string|null $tempat_lahir
 * @property string|null $tanggal_lahir
 * @property string|null $status
 * @property string|null $pendidikan
 * @property string|null $no_telepon
 * @property string|null $email
 *
 * @property Berobat[] $berobats
 */
class Pasien extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pasien';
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
        }
        return parent::beforeSave($insert);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'default', 'value' => null],
            [['id'], 'integer'],
            [['nama_pasien', 'ktp', 'jenis_kelamin', 'agama', 'alamat', 'tempat_lahir', 'tanggal_lahir', 'status', 'pendidikan', 'no_telepon', 'email'], 'string'],
            [['id'], 'unique'],

            ['id', 'integer', 'message' => 'ID harus diisi'],
            ['id', 'string', 'max' => 16], // Adjust the max length as needed
            // Optionally, you can also use a regular expression to allow only numbers
            ['id', 'match', 'pattern' => '/^[0-9]*$/', 'message' => 'ID hanya bisa dimasukan menggunakan angka digit.'],

            [['tanggal_lahir'], 'required'],
            [['tanggal_lahir'], 'date', 'format' => 'php:Y-m-d'], // Adjust format as needed
            
            ['ktp', 'integer', 'message' => 'KTP harus valid'],
            ['ktp', 'string', 'max' => 16], // Adjust the max length as needed
            // Optionally, you can also use a regular expression to allow only numbers
            ['ktp', 'match', 'pattern' => '/^[0-9]*$/', 'message' => 'KTP hanya bisa dimasukan menggunakan angka digit.'],
            
            ['no_telepon', 'integer', 'message' => 'Nomor harus valid'],
            ['no_telepon', 'string', 'max' => 15], // Adjust the max length as needed
            // Optionally, you can also use a regular expression to allow only numbers
            ['no_telepon', 'match', 'pattern' => '/^[0-9]*$/', 'message' => 'Nomor Telepon hanya bisa dimasukan menggunakan angka digit.'],

        ];
    }

    public static function getAgamaOptions()
    {
        return [
            'Islam' => 'Islam',
            'Protestan' => 'Protestan',
            'Katolik' => 'Katolik',
            'Hindu' => 'Hindu',
            'Buddha' => 'Buddha',
            'Konghucu' => 'Konghucu',
            // Add other options as needed
        ];

        return $this->render('create', [
            'model' => $model,
            'agamaOptions' => $agamaOptions,
        ]);
    }

    public static function getPendidikanOptions()
    {
        return [
            'Tidak / Belum Sekolah' => 'Tidak / Belum Sekolah',
            'Pendidikan Anak Usia Dini (PAUD)' => 'Pendidikan Anak Usia Dini (PAUD)',
            'Sekolah Dasar (SD)' => 'Sekolah Dasar (SD)',
            'Sekolah Menengah Pertama (SMP)' => 'Sekolah Menengah Pertama (SMP)',
            'Sekolah Menengah Atas/Kejuruan (SMA/SMK)' => 'Sekolah Menengah Atas/Kejuruan (SMA/SMK)',
            'Diploma (D3/D4)' => 'Diploma (D3/D4)',
            'Sarjana (S1)' => 'Sarjana (S1)',
            'Magister (S2)' => 'Magister (S2)',
            'Doktor (S3)' => 'Doktor (S3)',
            // Add other options as needed
        ];

        return $this->render('create', [
            'model' => $model,
            'pendidikanOptions' => $pendidikanOptions,
        ]);
    }

    public static function getStatusOptions()
    {
        return [
            'Belum Kawin' => 'Belum Kawin',
            'Kawin' => 'Kawin',
            'Cerai Hidup' => 'Cerai Hidup',
            'Cerai Mati' => 'Cerai Mati',
            'Tidak Kawin' => 'Tidak Kawin',
            // Add other options as needed
        ];

        return $this->render('create', [
            'model' => $model,
            'statusOptions' => $statusOptions,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID Pasien',
            'nama_pasien' => 'Nama Lengkap',
            'ktp' => 'Ktp',
            'jenis_kelamin' => 'Jenis Kelamin',
            'agama' => 'Agama',
            'alamat' => 'Alamat Lengkap',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'status' => 'Status',
            'pendidikan' => 'Pendidikan',
            'no_telepon' => 'Nomor Telepon',
            'email' => 'Email',
        ];
    }

    /**
     * Gets query for [[Berobats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBerobats()
    {
        return $this->hasMany(Berobat::class, ['pasien_id' => 'id']);
    }
}
