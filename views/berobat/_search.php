<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BerobatSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="berobat-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'pasien_id') ?>

    <?= $form->field($model, 'nomor_induk_dokter') ?>

    <?= $form->field($model, 'tanggal_berobat') ?>

    <?= $form->field($model, 'keluhan_pasien') ?>

    <?php // echo $form->field($model, 'hasil_diagnosa') ?>

    <?php // echo $form->field($model, 'penatalaksanaan') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
