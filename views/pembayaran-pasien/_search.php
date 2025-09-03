<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PembayaranPasienSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="pembayaran-pasien-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'resep_obat_id') ?>

    <?= $form->field($model, 'uang_berobat') ?>

    <?= $form->field($model, 'pembayaran') ?>

    <?= $form->field($model, 'tanggal_pembayaran') ?>

    <?php // echo $form->field($model, 'keterangan_pembayaran') ?>

    <?php // echo $form->field($model, 'kode_pembayaran') ?>

    <?php // echo $form->field($model, 'dokter_id') ?>

    <?php // echo $form->field($model, 'pasien_id') ?>

    <?php // echo $form->field($model, 'obat_id') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
