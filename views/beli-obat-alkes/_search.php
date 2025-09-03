<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BeliObatAlkesSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="beli-obat-alkes-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'no_faktur') ?>

    <?= $form->field($model, 'tanggal_beli') ?>

    <?= $form->field($model, 'pembayaran_kas') ?>

    <?= $form->field($model, 'gudang_id') ?>

    <?php // echo $form->field($model, 'supplier_id') ?>

    <?php // echo $form->field($model, 'jumlah_barang') ?>

    <?php // echo $form->field($model, 'unit') ?>

    <?php // echo $form->field($model, 'harga_barang') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
