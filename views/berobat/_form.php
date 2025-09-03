<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Berobat;

/** @var yii\web\View $this */
/** @var app\models\Berobat $model */
/** @var yii\widgets\ActiveForm $form */
$this->registerCssFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css');
$this->registerJsFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

$id = $model->pasien_id;
$nomor_induk = $model->nomor_induk_dokter;
?>

<div class="container">
    <div class="berobat-form mt-4 mb-4 p-4 border rounded shadow-sm">

        <?php $form = ActiveForm::begin([
            'options' => ['class' => 'form-horizontal'],
        ]); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'pasien_id')->dropDownList(
                    Berobat::getPasienn(), // Use Berobat::getPasienn() to get the options
                    [
                        'prompt' => '-- Pilih Pasien --',
                        'id' => 'user_dropdown',
                        'options' => [
                            $id => ['Selected' => true]
                        ],
                        'class' => 'form-control',
                    ]
                )->label('Nama Pasien'); ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'nomor_induk_dokter')->dropDownList(
                    Berobat::getDokterr(), // Use Berobat::getDokterr() to get the options
                    [
                        'prompt' => '-- Pilih Dokter --',
                        'id' => 'dokter_dropdown',
                        'options' => [
                            $nomor_induk => ['Selected' => true]
                        ],
                        'class' => 'form-control',
                    ]
                )->label('Nama Dokter'); ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'tanggal_berobat')->input('date', [
                    'min' => '1900-01-01', // Minimum date allowed
                    'max' => date('Y-m-d'), // Maximum date (current date)
                    'class' => 'form-control'
                ]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'penatalaksanaan')->dropDownList(
                    Berobat::getPenatalaksanaanOptions(), // Call the method that returns the options
                    [
                        'prompt' => '-- Pilih Penatalaksanaan --',
                        'class' => 'form-control'
                    ]
                ) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <?= $form->field($model, 'keluhan_pasien')->textarea(['rows' => 6, 'class' => 'form-control']) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <?= $form->field($model, 'hasil_diagnosa')->textarea(['rows' => 6, 'class' => 'form-control']) ?>
            </div>
        </div>
    </div>    

    <div class="form-group">
        <div class="col-md-12">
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
                    <h5 class="modal-title" id="exampleModalLabel">Petunjuk Resep</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Isi petunjuk Anda di sini -->
                    <p><b>1.</b> Untuk Dropdown <b>Nama Pasien</b> 
                    yaitu pilihan nama yang sudah melakukan <b>Pendaftran Pasien</b></p>
                    <p><b>2.</b> Untuk Dropdown <b>Nama Dokter</b> 
                    yaitu pilihan nama yang sudah ditambahkan pada <b>Master Dokter</b></p>
                    <p><b>3.</b> Untuk Dropdown <b>Penatalaksanaan</b> 
                    yaitu tata laksana pemeriksaan terhadap pasien</p>
                    <p><b>4.</b> Untuk <b>Keluhan Pasien</b> 
                    yaitu keluhan/kendala yang didapatkan oleh pasien</p>
                    <p><b>5.</b> Untuk <b>Hasil Diagnosa</b> 
                    yaitu hasil pemeriksaan pasien melalui tata laksana pemeriksaan</p>
                    <p><b>6.</b> Tombol <button type="button" class="btn btn-success">Save</button> 
                    yaitu untuk menyimpan Kartu Stok Barang</p>
                    <p><b>7.</b> Tombol <button type="button" class="btn btn-warning">Reset</button> 
                    yaitu untuk mengulang form atau mengembalikan form sebelumnya</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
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