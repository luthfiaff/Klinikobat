<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Obat;

/** @var yii\web\View $this */
/** @var app\models\Obat $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container">
    <div class="obat-form mt-4 mb-4 p-4 border rounded shadow-sm">

        <?php $form = ActiveForm::begin(); ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'nama_obat')->textInput(['class' => 'form-control']) ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'bentuk_obat')->dropDownList(
                    Obat::getBentukOptions(),
                    ['prompt' => '-- Pilih Bentuk Obat --', 'class' => 'form-control']
                ) ?>
            </div>
        </div>    

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'manfaat_obat')->textArea(['rows' => 6, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'konsumsi')->radioList([
                    'Dewasa' => 'Dewasa',
                    'Lansia' => 'Lansia',
                    'Anak-Anak' => 'Anak-Anak',
                    'Dewasa, Lansia, dan Anak-Anak' => 'Dewasa, Lansia, dan Anak-Anak',
                    'Dewasa, dan Anak-Anak' => 'Dewasa, dan Anak-Anak',
                    'Dewasa, dan Lansia' => 'Dewasa, dan Lansia'    
                ], [
                    'item' => function($index, $label, $name, $checked, $value) {
                        return "<div class='form-check mb-2'>" .
                            "<input class='form-check-input' type='radio' name='{$name}' value='{$value}' " . ($checked ? "checked='checked'" : "") . "> " .
                            "<label class='form-check-label'>" . $label . "</label>" .
                            "</div>";
                    }
                ]) ?>
            </div>
        </div>
    </div>        

        <div class="form-group">
            <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
            <?= Html::resetButton('Reset', ['class' => 'btn btn-warning']) ?>
        </div>

        <?php ActiveForm::end(); ?>

</div>
