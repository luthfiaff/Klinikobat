<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Karyawan;

/** @var yii\web\View $this */
/** @var app\models\Karyawan $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container">
    <div class="karyawan-form mt-4 mb-4 p-4 border rounded shadow-sm">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'nama_karyawan')->textInput(['rows' => 6]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'jabatan')->dropDownList(
                    Karyawan::getJabatanOptions(),
                    ['prompt' => '-- Pilih Jabatan --'] 
                ) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'penugasan')->dropDownList(
                    Karyawan::getPenugasanOptions(),
                    ['prompt' => '-- Pilih Penugasan --'] 
                ) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'tingkatan')->dropDownList(
                    Karyawan::getTingkatanOptions(),
                    ['prompt' => '-- Pilih Tingkatan --'] 
                ) ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'alamat')->textarea(['rows' => 6]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'email')->textInput(['rows' => 6]) ?>
                <?= $form->field($model, 'no_telepon')->textInput(['type' => 'number', 'min' => 0, 'class' => 'form-control']) ?>
            </div>
        </div>

    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-warning']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
