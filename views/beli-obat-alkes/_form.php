<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\BeliObatAlkes;
use app\models\Gudang;

$this->registerCssFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css');
$this->registerJsFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

$id_gudang = $model->gudang_id;
$id_supplier = $model->supplier_id;

/** @var yii\web\View $this */
/** @var app\models\BeliObatAlkes $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container">
    <div class="beli-obat-alkes-form mt-4 mb-4 p-4 border rounded shadow-sm">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'tanggal_beli')->input('date', [
                    'min' => '1900-01-01',
                    'max' => date('Y-m-d'),
                    'class' => 'form-control'
                ]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'pembayaran_kas')->dropDownList(
                    BeliObatAlkes::getKasOptions(),
                    ['prompt' => '-- Pilih Kas Pembayaran --', 'class' => 'form-control']
                ) ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'gudang_id')->dropDownList(
                    BeliObatAlkes::getGudangg(), // Use Berobat::getCreate() to get the options
                    [
                        'prompt' => '-- Pilih Barang --',
                        'id' => 'gudangId',
                        'options' => [
                            $id_gudang => ['Selected' => true]
                        ],
                    ],
                )->label('Nama Barang'); ?>
            </div>  
            <div class="col-md-6">
                <?= $form->field($model, 'supplier_id')->dropDownList(
                    BeliObatAlkes::getSupplierr(), // Use Berobat::getCreate() to get the options
                    [
                        'prompt' => '-- Pilih Nama Supplier (Perusahaan) --',
                        'id' => 'user_dropdown',
                        'options' => [
                            $id_supplier => ['Selected' => true]
                        ],
                    ],
                )->label('Nomor Supplier (Perusahaan)'); ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?= $form->field($model, 'jumlah_barang')->textInput(['id' => 'jumlahBarang', 'oninput' => 'this.value = this.value.replace(/[^0-9]/g, "")']) ?>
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
                <h5 class="modal-title" id="exampleModalLabel">Petunjuk Pembelian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Isi petunjuk Anda di sini -->
                <p><b>1.</b> Untuk Dropdown <b>Pembayaran Kas</b> 
                yaitu pembayaran yang dilakukan dengan kas besar atau kecil</p>
                <p><b>2.</b> Untuk Dropdown <b>Nama Barang</b> 
                yaitu barang yang sudah ditambahkan pada <b>Gudang</b> dan kita pilih barang tersebut</p>
                <p><b>3.</b> Untuk Dropdown <b>Nama Supplier (Perusahaan)</b> 
                yaitu nama penanggung jawab barang atau yang memegang barang tersebut</p>
                <p><b>4.</b> Masukan <b>Jumlah Barang</b> 
                yang akan diambil/dibeli</p>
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
<script>
$(function() {
    $('.datepicker').datepicker({
        dateFormat: 'dd/mm/yy',
        changeYear: true,
        changeMonth: true
    });
});
</script>

