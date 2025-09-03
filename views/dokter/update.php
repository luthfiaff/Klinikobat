<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Dokter $model */

$this->title = 'Ubah Data : ' . $model->nomor_induk;
$this->params['breadcrumbs'][] = ['label' => 'Master Dokter', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nomor_induk, 'url' => ['view', 'nomor_induk' => $model->nomor_induk]];
$this->params['breadcrumbs'][] = 'Ubah';
?>
<div class="container">
    <div class="dokter-update mt-4 mb-4 p-4 border rounded shadow-sm">

    <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

    </div>
</div>
