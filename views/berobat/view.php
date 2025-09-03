<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Berobat $model */

$this->title = $model->kode_antrian;
$this->params['breadcrumbs'][] = ['label' => 'BEROBAT PASIEN', 'url' => ['info']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="berobat-update mt-4 mb-4 p-4 border rounded shadow-sm">

    <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>
    
    <p>
        <?= Html::a('Ubah', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Hapus', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <div class="container">
        <div class="berobat-update mt-4 mb-4 p-4 border rounded shadow-sm">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'kode_antrian',
                    [
                        'label' => 'Nama Pasien',
                        'value' => function($data) {
                            // Asumsi Pasien adalah model di namespace yang sesuai
                            $pasien = \app\models\Pasien::findOne($data->pasien_id);
                            return $pasien ? $pasien->nama_pasien : 'Data tidak ditemukan';
                        }
                    ],
                    [
                        'label' => 'Nama Dokter',
                        'value' => function($data) {
                            // Asumsi Dokter adalah model di namespace yang sesuai
                            $dokter = \app\models\Dokter::findOne($data->nomor_induk_dokter);
                            return $dokter ? $dokter->nama_dokter : 'Data tidak ditemukan';
                        }
                    ],
                    'tanggal_berobat:ntext',
                    'keluhan_pasien:ntext',
                    'hasil_diagnosa:ntext',
                    'penatalaksanaan:ntext',
                ],
            ]) ?>
        </div>
    </div>

    </div>
</div>
