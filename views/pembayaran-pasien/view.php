<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\PembayaranPasien $model */

$this->title = $model->kode_pembayaran;
$this->params['breadcrumbs'][] = ['label' => 'PEMBAYARAN PASIEN', 'url' => ['info']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="container">
    <div class="pembayaran-pasien-view mt-4 mb-4 p-4 border rounded shadow-sm">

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
            <div class="pembayaran-pasien-view mt-4 mb-4 p-4 border rounded shadow-sm">
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        [
                            'label' => 'Kode Resep Obat / Uang Berobat Pasien',
                            'value' => function($data) {
                                // Asumsi Pasien adalah model di namespace yang sesuai
                                $resep = \app\models\ResepObat::findOne($data->resep_obat_id);
                                if ($resep) {
                                    return $resep->custom_id . ' - ' . $resep->uang_berobat;
                                } else {
                                    return 'Data tidak ditemukan';
                                }
                            }
                        ],
                        'pembayaran:ntext',
                        'tanggal_pembayaran:ntext',
                        'keterangan_pembayaran:ntext',
                        'kode_pembayaran:ntext',
                    ],
                ]) ?>
            </div>
        </div>

    </div>
</div>
