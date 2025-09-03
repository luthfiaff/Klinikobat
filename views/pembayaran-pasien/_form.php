<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\PembayaranPasien;
use app\models\ResepObat;

$this->registerCssFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css');
$this->registerJsFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

$resep_obat_id = $model->id;
// Assuming you have the selected ID
$selectedId = $model->resep_obat_id;

// Find the selected ResepObat model
$selectedResepObat = ResepObat::findOne($selectedId);

if ($selectedResepObat !== null) {
    $uangBerobat = $selectedResepObat->uang_berobat;
    // Do something with $uangBerobat
}

$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js', ['depends' => [\yii\web\YiiAsset::class]]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js', ['depends' => [\yii\web\YiiAsset::class]]);

/** @var yii\web\View $this */
/** @var app\models\PembayaranPasien $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container">
    <div class="pembayaran-pasien-create mt-4 mb-4 p-4 border rounded shadow-sm">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'resep_obat_id')->dropDownList(
                    PembayaranPasien::getResepObatt(), // Use Berobat::getCreate() to get the options
                        [
                            'prompt' => '-- Pilih Resep Kode --',
                            'id' => 'user_dropdown',
                            'options' => [
                                $resep_obat_id => ['Selected' => true]
                            ],
                        ]
                    )->label('Nama Kode & Uang Berobat'); ?>
            </div>
            <div class="col-md-6">         
                <?= $form->field($model, 'pembayaran')->textInput(['id' => 'pembayaran']) ?>
            </div>
        </div>        
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'tanggal_pembayaran')->input('date', [
                'min' => '1900-01-01', // Minimum date allowed
                'max' => date('Y-m-d'), // Maximum date (current date)
                ]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'keterangan_pembayaran')->dropDownList(
                $model::getStatusList(),
                ['prompt' => 'Pilih Status']
                ) ?>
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
                <p><b>1.</b> Untuk Dropdown <b>Nama Kode &  Uang Berobat</b> 
                yaitu pilihan kode yang sudah diambil pada <b>Resep Obat Dokter</b></p>
                <p><b>2.</b> Untuk <b>Pembayaran</b> 
                yaitu pembayaran yang sudah mengambil <b>Resep Obat Dokter</b></p>
                <p><b>3.</b> Untuk Dropdown <b>Keterangan Pembayaran</b> 
                yaitu keterangan pembayaran pasien (Lunas, Belum Lunas, dan Belum Bayar)</p>
                <p><b>4.</b> Tombol <button type="button" class="btn btn-success">Save</button> 
                yaitu untuk menyimpan Kartu Stok Barang</p>
                <p><b>5.</b> Tombol <button type="button" class="btn btn-warning">Reset</button> 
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
        dateFormat: 'dd/mm/yy', // Set your desired format
        changeYear: true,
        changeMonth: true
    });
});
</script>

<?php
$script = <<< JS
    $(document).ready(function() {
        $('#pembayaran').mask('000.000.000.000.000', {reverse: true});
    });
JS;
$this->registerJs($script);
?>


