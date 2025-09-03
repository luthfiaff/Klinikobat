<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "supplier".
 *
 * @property int $id
 * @property string|null $kode_supplier
 * @property string|null $nama_perusahaan
 * @property string|null $alamat
 * @property string|null $no_telepon
 * @property string|null $email_supplier
 */
class Supplier extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'supplier';
    }

    public static function generateKodeId()
    {
        $numericLength = 5;
        $randomNumericPart = random_int(0, pow(10, $numericLength) - 1);
        $formattedNumericPart = str_pad($randomNumericPart, $numericLength, '0', STR_PAD_LEFT);
        return 'SP' . $formattedNumericPart;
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
            $this->kode_supplier = self::generateKodeId();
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
            [['kode_supplier', 'nama_perusahaan', 'alamat', 'no_telepon', 'email_supplier'], 'string'],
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
            'id' => 'ID Supplier',
            'kode_supplier' => 'Kode Supplier',
            'nama_perusahaan' => 'Nama Perusahaan',
            'alamat' => 'Alamat Perusahaan',
            'no_telepon' => 'Nomor Telepon',
            'email_supplier' => 'Email Supplier',
        ];
    }

    public function getSuppliers()
    {
        return $this->hasMany(Gudang::class, BeliObatAlkes::class, ['supplier_id' => 'id']);
    }
}
