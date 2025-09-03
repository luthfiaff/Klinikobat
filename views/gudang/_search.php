<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\GudangSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="gudang-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'kode_barang') ?>

    <?= $form->field($model, 'obat_id') ?>

    <?= $form->field($model, 'jumlah_barang') ?>

    <?= $form->field($model, 'unit') ?>

    <?php // echo $form->field($model, 'harga_barang') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
