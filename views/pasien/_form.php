<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Pasien $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container">
    <div class="pasien-form mt-4 mb-4 p-4 border rounded shadow-sm">

    <?php $form = ActiveForm::begin([
        'options' => ['class' => 'form-horizontal'],
    ]); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'nama_pasien')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'ktp')->textInput(['type' => 'number', 'min' => 0, 'step' => '1', 'maxlength' => 16, 'class' => 'form-control']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'jenis_kelamin')->radioList([
                'Laki-Laki' => 'Laki-Laki', // Value 'L' represents Male
                'Perempuan' => 'Perempuan' // Value 'P' represents Female
            ], [
                'item' => function($index, $label, $name, $checked, $value) {
                    return "<div class='form-check'>" .
                        "<input class='form-check-input' type='radio' name='{$name}' value='{$value}' " . ($checked ? "checked='checked'" : "") . "> " .
                        "<label class='form-check-label'>" . $label . "</label>" .
                        "</div>";
                }
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'agama')->dropDownList(
                app\models\Pasien::getAgamaOptions(),
                ['prompt' => '-- Pilih Agama --', 'class' => 'form-control']
            ) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'alamat')->textarea(['rows' => 6, 'class' => 'form-control']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'tempat_lahir')->textInput(['class' => 'form-control']) ?>
            <?= $form->field($model, 'tanggal_lahir')->input('date', [
                'min' => '1900-01-01',
                'max' => date('Y-m-d'),
                'class' => 'form-control'
            ]) ?>
        </div>
    </div>

    <div class="row">
        
        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList(
                app\models\Pasien::getStatusOptions(),
                ['prompt' => '-- Pilih Status Perkawinan --', 'class' => 'form-control']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'pendidikan')->dropDownList(
                app\models\Pasien::getPendidikanOptions(),
                ['prompt' => '-- Pilih Pendidikan Terakhir --', 'class' => 'form-control']
            ) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'no_telepon')->textInput(['type' => 'number', 'min' => 0, 'class' => 'form-control']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
        </div>
    </div>

    </div>

    <div class="form-group">
        <div class="col-md-12">
            <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
            <?= Html::resetButton('Reset', ['class' => 'btn btn-warning']) ?>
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
