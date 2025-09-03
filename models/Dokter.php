<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "dokter".
 *
 * @property int $nomor_induk
 * @property string|null $nama_dokter
 * @property string|null $spesialis
 * @property string|null $no_telepon
 *
 * @property Berobat[] $berobats
 */
class Dokter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dokter';
    }

    public static function generateNIId()
    {
        // Tentukan panjang dari bagian numerik ID
        $numericLength = 18;

        // Menghasilkan angka acak dengan panjang yang ditentukan
        $randomNumericPart = random_int(0, pow(10, $numericLength) - 1);
        
        // Format angka acak untuk memastikan panjangnya sesuai
        $formattedNumericPart = str_pad($randomNumericPart, $numericLength, '0', STR_PAD_LEFT);

        return 'SIP' . $formattedNumericPart;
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
            $this->nomor_induk = self::generateNIId();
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
            [['nama_dokter', 'spesialis', 'no_telepon', 'nomor_induk'], 'string'],
            [['nomor_induk'], 'unique'],
            ['no_telepon', 'integer', 'message' => 'Nomor harus valid'],
            ['no_telepon', 'string', 'max' => 15], // Adjust the max length as needed
            // Optionally, you can also use a regular expression to allow only numbers
            ['no_telepon', 'match', 'pattern' => '/^[0-9]*$/', 'message' => 'Nomor Telepon hanya bisa dimasukan menggunakan angka digit.'],
        ];
    }

    public static function getSpesialisOptions()
    {
        return [
            'Anak' => 'Anak',
            'Penyakit Dalam' => 'Penyakit Dalam',
            'Jiwa' => 'Jiwa',
            'Gigi' => 'Gigi',
            'THT (Telinga, Hidung, Tenggorokan)' => 'THT (Telinga, Hidung, Tenggorokan)',
            'Kulit & Kelamin' => 'Kulit & Kelamin',
            'Kandungan & Kebidanan' => 'Kandungan & Kebidanan',
            'Mata' => 'Mata',
            'Dokter Gigi' => 'Dokter Umum',
            'Psikolog Klinis' => 'Psikolog Klinis',
            'Ahli Gizi' => 'Ahli Gizi',
            // Add other options as needed
        ];

        return $this->render('create', [
            'model' => $model,
            'spesialisOptions' => $spesialisOptions,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID Dokter',
            'nomor_induk' => 'Nomor Induk',
            'nama_dokter' => 'Nama Dokter',
            'spesialis' => 'Spesialis',
            'no_telepon' => 'Nomor Telepon',
        ];
    }

    /**
     * Gets query for [[Berobats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBerobats()
    {
        return $this->hasMany(Berobat::classname(), ['nomor_induk_dokter' => 'id']);
    }
}
