<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\KartuStok;

$this->registerCssFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css');
$this->registerJsFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

$id1 = $model->gudang_id;
$id2 = $model->obat_alkes_id;
/** @var yii\web\View $this */
/** @var app\models\KartuStok $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container">
    <div class="kartu-stok-form mt-4 mb-4 p-4 border rounded shadow-sm">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'gudang_id')->dropDownList(
                        KartuStok::getGudangg(),
                        [
                            'prompt' => '-- Pilih Barang --',
                            'id' => 'user_dropdown',
                            'options' => [
                                $id1 => ['Selected' => true]
                            ],
                            'class' => 'form-control',
                        ]
                )->label('Gudang Barang | Jumlah Barang'); ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'obat_alkes_id')->dropDownList(
                    KartuStok::getBeliobatalkess(),
                    [
                        'prompt' => '-- Pilih Barang --',
                        'id' => 'user_dropdown',
                        'options' => [
                            $id2 => ['Selected' => true] // Assuming $id2 is the ID you want to be pre-selected
                        ],
                        'class' => 'form-control',
                    ]
                )->label('Pembelian Barang | Jumlah Barang'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'tanggal_masuk')->input('date', [
                        'min' => '1900-01-01',
                        'max' => date('Y-m-d'),
                        'class' => 'form-control'
                ]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'tanggal_keluar')->input('date', [
                            'min' => '1900-01-01',
                            'max' => date('Y-m-d'),
                            'class' => 'form-control'
                ]) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($model, 'jumlah_masuk')->textInput(['id' => 'jumlahMasuk'])  ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'jumlah_keluar')->textInput(['id' => 'jumlahKeluar'])  ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'jumlah_stok')->textInput(['id' => 'jumlahStok', 'readonly' => true])  ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'deskripsi')->textarea(['rows' => 6]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'catatan')->textarea(['rows' => 6]) ?>
            </div>
        </div>
    </div>    

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-warning']) ?>
        <!-- Tombol untuk memicu modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        Petunjuk
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Petunjuk Pelaporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Isi petunjuk Anda di sini -->
                <p><b>1.</b> Untuk Dropdown <b>Gudang Barang</b> 
                harus ada barang dengan jumlah stok yang dimiliki pada tampilan <b>Gudang</b></p>
                <p><b>2.</b> Untuk Dropdown <b>Pembelian Barang</b> 
                harus ada jumlah stok pembelian barang pada tampilan <b>Pembelian Obat & Alkes</b></p>
                <p><b>3.</b> Masukan <b>Jumlah Masuk</b> 
                Harus sama dengan jumlah <b>Gudang Barang</b></p>
                <p><b>4.</b> Masukan <b>Jumlah Keluar</b> 
                Harus sama dengan jumlah <b>Pembelian Barang</b></p>
                <p><b>5.</b> Tombol <button type="button" class="btn btn-success">Save</button> 
                yaitu untuk menyimpan Kartu Stok Barang</p>
                <p><b>6.</b> Tombol <button type="button" class="btn btn-warning">Reset</button> 
                yaitu untuk mengulang form atau mengembalikan form sebelumnya</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
            </div>
        </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<?php
$this->registerJs(<<<JS
    function calculateSubTotal() {
        var jumlahMasuk = parseFloat($('#jumlahMasuk').val().replace(/[^0-9.]/g, '')) || 0;
        var jumlahKeluar = parseFloat($('#jumlahKeluar').val().replace(/[^0-9.]/g, '')) || 0;
        var jumlahStok = jumlahMasuk - jumlahKeluar;

        console.log('Jumlah Masuk:', jumlahMasuk);
        console.log('Jumlah Keluar:', jumlahKeluar);
        console.log('Jumlah Stok:', jumlahStok);

        $('#jumlahStok').val(jumlahStok.toFixed(0));
    }

    $('#jumlahMasuk').on('input', calculateSubTotal);
    $('#jumlahKeluar').on('input', calculateSubTotal);

    $(document).ready(function() {
        calculateSubTotal();
    });
JS
);
?>