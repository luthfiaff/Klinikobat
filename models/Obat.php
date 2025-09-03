<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "obat".
 *
 * @property int $id
 * @property string|null $nama_obat
 * @property string|null $bentuk_obat
 *
 * @property ResepObat[] $resepObats
 */
class Obat extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'obat';
    }

    public static function generateKodeId()
    {
        // Find the maximum custom ID from the database
            $maxKodeId = self::find()
            ->select('MAX(kode_obat)')
            ->scalar();

        // Extract the numeric part of the ID and increment it
        if ($maxKodeId) {
            // Remove the prefix 'Kode#' and convert the remaining part to an integer
            $numericPart = (int) substr($maxKodeId, 7); // Length of 'custom#' is 7
        } else {
            $numericPart = 0;
        }

        // Increment and format the numeric part
        $nextNumericPart = str_pad($numericPart + 1, 6, '0', STR_PAD_LEFT); // Length of 3; adjust as needed

        return 'K-OBAT# ' . $nextNumericPart;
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
            $this->kode_obat = self::generateKodeId();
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
            [['nama_obat', 'bentuk_obat', 'manfaat_obat', 'konsumsi', 'kode_obat'], 'string'],
            [['id'], 'unique'],
        ];
    }

    public static function getBentukOptions()
    {
        return [
            'Tablet' => 'Tablet',
            'Tablet Kunyah' => 'Tablet Kunyah',
            'Tablet Isap' => 'Tablet Isap',
            'Tablet Salut Seraput' => 'Tablet Salut Seraput',
            'Tablet Oral' => 'Tablet Oral',
            'Sirop' => 'Sirop',
            'Sirop Kering' => 'Sirop Kering',
            'Kapsul' => 'Kapsul',
            'Kaplet' => 'Kaplet',
            'Krim' => 'Krim',
            'Koyo' => 'Koyo',
            'Spray' => 'Spray',
            'Salep' => 'Salep',
            'Minyak Gosok' => 'Minyak Gosok',
            'Balsem' => 'Balsem',
            'Gel' => 'Gel',
            'Drops (Tetes)' => 'Drops (Tetes)',
            'Tetes Mata' => 'Tetes Mata',
            'Tetes Telinga' => 'Tetes Telinga',
            'Pil' => 'Pil',
            'Puyer' => 'Puyer',
            'Suntik' => 'Suntik',
            'Cairan Suntik' => 'Cairan Suntik',
            'Cairan Enema' => 'Cairan Enema',
            'Cairan Obat Luar' => 'Cairan Obat Luar',
            'Infus' => 'Infus',
            'Suspensi' => 'Suspensi',
            'Serbuk' => 'Serbuk',
            'Serbuk Injeksi' => 'Serbuk Injeksi',
            'Serbuk Suntik' => 'Serbuk Suntik',
            'Permen pelega tenggorokan (lozenges)' => 'Permen pelega tenggorokan (lozenges)',
            'Kaplet Salut Seraput' => 'Kaplet Salut Seraput',
            
            // Add other options as needed
        ];

        return $this->render('create', [
            'model' => $model,
            'bentukOptions' => $bentukOptions,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID Obat',
            'kode_obat' => 'Kode Obat',
            'nama_obat' => 'Nama Obat',
            'bentuk_obat' => 'Bentuk Obat',
            'manfaat_obat' => 'Manfaat Obat',
            'konsumsi' => 'Dikonsumsi Oleh',
        ];
    }
    

    /**
     * Gets query for [[ResepObats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResepObats()
    {
        return $this->hasMany(ResepObat::class, ['obat_id' => 'id']);
    }

    public function getGudangs()
    {
        return $this->hasMany(Gudang::class, ['obat_id' => 'id']);
    }
}
