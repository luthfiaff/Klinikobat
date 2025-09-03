<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Gudang;

$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js', ['depends' => [\yii\web\YiiAsset::class]]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js', ['depends' => [\yii\web\YiiAsset::class]]);
$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);


/** @var yii\web\View $this */
/** @var app\models\Gudang $model */
/** @var yii\widgets\ActiveForm $form */

$id = $model->obat_id;
?>

<div class="container">
    <div class="gudang-form mt-4 mb-4 p-4 border rounded shadow-sm">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'obat_id')->dropDownList(
                    Gudang::getObatt(),
                    [
                        'prompt' => '-- Pilih Barang --',
                        'id' => 'user_dropdown',
                        'options' => [
                            $id => ['Selected' => true]
                        ],
                        'class' => 'form-control',
                    ]
                )->label('Nama Barang'); ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'unit')->dropDownList(
                    Gudang::getUnitOptions(),
                    [
                        'prompt' => '-- Pilih Unit PCS --',
                        'class' => 'form-control'
                    ]
                ) ?>
            </div>
        </div>    

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'jumlah_barang')->textInput(['id' => 'jumlahBarang']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'harga_barang')->textInput(['id' => 'hargaBarang']) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <?= $form->field($model, 'sub_total')->textInput(['id' => 'subTotal', 'readonly' => true]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'karyawan_id')->dropDownList(
                    Gudang::getKaryawann(),
                    [
                        'prompt' => '-- Pilih Karyawan --',
                        'id' => 'user_dropdown',
                        'options' => [
                            $id => ['Selected' => true]
                        ],
                        'class' => 'form-control',
                    ]
                )->label('Nama Karyawan Yang Bertanggung Jawab'); ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'supplier_id')->dropDownList(
                    Gudang::getSupplierr(),
                    [
                        'prompt' => '-- Pilih Supplier --',
                        'id' => 'user_dropdown',
                        'options' => [
                            $id => ['Selected' => true]
                        ],
                        'class' => 'form-control',
                    ]
                )->label('Nama Supplier (Perusahaan)'); ?>
            </div>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-warning']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
$this->registerJs(<<<JS
    function calculateSubTotal() {
        var jumlahBarang = parseFloat($('#jumlahBarang').val().replace(/[^0-9.]/g, '')) || 0;
        var hargaBarang = parseFloat($('#hargaBarang').val().replace(/[^0-9.]/g, '')) || 0;
        var subTotal = jumlahBarang * hargaBarang;

        console.log('Jumlah Barang:', jumlahBarang);
        console.log('Harga Barang:', hargaBarang);
        console.log('Sub Total:', subTotal);

        $('#subTotal').val(subTotal.toFixed(0));
    }

    $('#jumlahBarang').on('input', calculateSubTotal);
    $('#hargaBarang').on('input', calculateSubTotal);

    $(document).ready(function() {
        calculateSubTotal();
    });
JS
);
?>

