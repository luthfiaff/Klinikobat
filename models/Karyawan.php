<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "karyawan".
 *
 * @property int $id
 * @property string|null $kode_karyawan
 * @property string|null $nama_karyawan
 * @property string|null $alamat
 * @property string|null $no_telepon
 * @property string|null $email
 * @property string|null $jabatan
 * @property string|null $penugasan
 * @property string|null $tingkatan
 */
class Karyawan extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'karyawan';
    }

    public static function generateKodeId()
    {
        $numericLength = 8;
        $randomNumericPart = random_int(0, pow(10, $numericLength) - 1);
        $formattedNumericPart = str_pad($randomNumericPart, $numericLength, '0', STR_PAD_LEFT);
        return 'KAR' . $formattedNumericPart;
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
            $this->kode_karyawan = self::generateKodeId();
        }
        return parent::beforeSave($insert);
    }

    public static function getJabatanOptions()
    {
        return [
            'Apoteker' => 'Apoteker',
            'Karyawan Tetap' => 'Karyawan Tetap',
            'Karyawan Magang' => 'Karyawan Magang',
            'Training' => 'Training',
            'Analysis' => 'Analysis',
            // Add other options as needed
        ];
    }

    public static function getPenugasanOptions()
    {
        return [
            'Penanggung Jawab Barang' => 'Penanggung Jawab Barang',
            'Pengecekan Barang' => 'Pengecekan Barang',
            'Tester Barang' => 'Tester Barang',
            'Analysis Barang' => 'Analysis Barang',
            'Pembuatan Laporan Barang' => 'Pembuatan Laporan Barang',
            // Add other options as needed
        ];
    }

    public static function getTingkatanOptions()
    {
        return [
            'Junior' => 'Junior',
            'Advance' => 'Advance',
            'Senior' => 'Senior',
            'Professional' => 'Professional',
            'Supervisor' => 'Supervisor',
            // Add other options as needed
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'default', 'value' => null],
            [['id'], 'integer'],
            [['kode_karyawan', 'nama_karyawan', 'alamat', 'no_telepon', 'email', 'jabatan', 'penugasan', 'tingkatan'], 'string'],
            [['id'], 'unique'],

            ['no_telepon', 'integer', 'message' => 'Nomor harus valid'],
            ['no_telepon', 'string', 'max' => 15], // Adjust the max length as needed
            // Optionally, you can also use a regular expression to allow only numbers
            ['no_telepon', 'match', 'pattern' => '/^[0-9]*$/', 'message' => 'Nomor Telepon hanya bisa dimasukan menggunakan angka digit.'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kode_karyawan' => 'Kode Karyawan',
            'nama_karyawan' => 'Nama Karyawan',
            'alamat' => 'Alamat',
            'no_telepon' => 'No Telepon',
            'email' => 'Email',
            'jabatan' => 'Jabatan',
            'penugasan' => 'Penugasan',
            'tingkatan' => 'Tingkatan',
        ];
    }

    public function getKaryawans()
    {
        return $this->hasMany(Gudang::class, ['karyawan_id' => 'id']);
    }
}
