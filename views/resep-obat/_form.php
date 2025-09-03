<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\ResepObat;
$id_berobat = $model->berobat_id;
$id_obat = $model->obat_id;

$this->registerJsFile('https://code.jquery.com/jquery-3.6.0.min.js', ['depends' => [\yii\web\YiiAsset::class]]);
$this->registerJsFile('https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js', ['depends' => [\yii\web\YiiAsset::class]]);
$this->registerCssFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css');
$this->registerJsFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

/** @var yii\web\View $this */
/** @var app\models\ResepObat $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container">
    <div class="resep-dokter-form mt-4 mb-4 p-4 border rounded shadow-sm">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'berobat_id')->dropDownList(
                    ResepObat::getBerobatt(), // Use Berobat::getCreate() to get the options
                    [
                        'prompt' => '-- Pilih Nama Pasien Yang Berobat --',
                        'id' => 'user_dropdown',
                        'options' => [
                            $id_berobat => ['Selected' => true]
                        ],
                    ],
                )->label('Nomor Berobat Pasien'); ?>
            </div>    
            <div class="col-md-6">
                <?= $form->field($model, 'obat_id')->dropDownList(
                    ResepObat::getObatt(), // Use Berobat::getCreate() to get the options
                        [
                            'prompt' => '-- Pilih Obat --',
                            'id' => 'user_dropdown',
                            'options' => [
                                $id_obat => ['Selected' => true]
                            ],
                        ]
                    )->label('Nama Obat'); ?>
            </div>
        </div>            

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'keterangan_resep')->textarea(['rows' => 6]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'uang_berobat')->textInput(['id' => 'uangBerobat']) ?>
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
                    <h5 class="modal-title" id="exampleModalLabel">Petunjuk Resep</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Isi petunjuk Anda di sini -->
                    <p><b>1.</b> Untuk Dropdown <b>Nama Berobat Pasien</b> 
                    yaitu pilihan nama yang sudah melakukan <b>Berobat Pasien</b></p>
                    <p><b>2.</b> Untuk Dropdown <b>Obat</b> 
                    yaitu pilihan obat yang sudah ditambahkan pada <b>Master Obat</b></p>
                    <p><b>3.</b> Untuk <b>Keterangan Resep Obat</b> 
                    yaitu keterangan untuk pasien terhadap obat yang diberikan oleh dokter</p>
                    <p><b>4.</b> Untuk <b>Pembayaran Pengobatan</b> 
                    yaitu melakukan tahap pembayaran yang sudah diberi obat untuk pasien</p>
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
    </div>

    <?php ActiveForm::end(); ?>

</div>
<?php
$script = <<< JS
    $(document).ready(function() {
        $('#uangBerobat').mask('000.000.000.000.000', {reverse: true});
    });
JS;
$this->registerJs($script);
?>