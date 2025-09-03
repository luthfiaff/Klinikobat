<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Dokter $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container">
    <div class="dokter-form mt-4 mb-4 p-4 border rounded shadow-sm">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama_dokter')->textInput(['rows' => 6]) ?>

    <?= $form->field($model, 'spesialis')->dropDownList(
    app\models\Dokter::getSpesialisOptions(), // Call the method that returns the options
    ['prompt' => 'Pilih Spesialis'] // Optional: Prompt message to display as the default value
    ) ?>

    <?= $form->field($model, 'no_telepon')->textInput(['type' => 'number', 'min' => 0]) ?>

    </div>
    
    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-warning']) ?>
    </div>

    <?php ActiveForm::end(); ?>
    
</div>
