<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\ResepObat $model */

$this->title = $model->custom_id;
$this->params['breadcrumbs'][] = ['label' => 'RESEP OBAT DOKTER', 'url' => ['info']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="container">
    <div class="resep-dokter-index mt-4 mb-4 p-4 border rounded shadow-sm">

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
            <div class="resep-dokter-index mt-4 mb-4 p-4 border rounded shadow-sm">
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'custom_id',
                        [
                            'label' => 'Nama Pasien Yang Berobat',
                            'value' => function($data) {
                            // $data adalah instance dari model Obat
                            $berobat = $data->getBerobat()->one(); // Ambil data Berobat terkait
                            $pasien = $berobat ? $berobat->getPasien()->one() : null; // Ambil Pasien dari Berobat
                            return $pasien ? $pasien->nama_pasien : 'Nama Tidak Diketahui';
                        }
                        ],
                        [
                            'label' => 'Nama Obat',
                            'value' => function($data) {
                                // Asumsi Dokter adalah model di namespace yang sesuai
                                $obat = \app\models\Obat::findOne($data->obat_id);
                                return $obat ? $obat->nama_obat : 'Data tidak ditemukan';
                            }
                        ],
                        'keterangan_resep:ntext',
                        'uang_berobat:ntext',
                    ],
                ]) ?>
            </div>
        </div>

    </div>
</div>
