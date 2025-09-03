<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Gudang $model */

$this->title = $model->kode_barang;
$this->params['breadcrumbs'][] = ['label' => 'Master Gudang', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="container">
    <div class="gudang-view mt-4 mb-4 p-4 border rounded shadow-sm">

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
        <div class="gudang-view mt-4 mb-4 p-4 border rounded shadow-sm">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'kode_barang:ntext',
                    [
                        'label' => 'Nama Barang',
                        'attribute' => 'nama_obat',
                        'value' => function($data) {
                            // Asumsi Pasien adalah model di namespace yang sesuai
                            $obat = \app\models\Obat::findOne($data->obat_id);
                            return $obat ? $obat->nama_obat : 'Data tidak ditemukan';
                        }
                    ],
                    'unit:ntext',
                    'jumlah_barang:ntext',
                    'harga_barang:ntext',
                    [
                        'attribute' => 'sub_total',
                        'value' => function($data) {
                            return $data->jumlah_barang * $data->harga_barang;
                        },
                        'format' => ['decimal', 0] // To format the number with two decimal places
                    ],
                    [
                        'label' => 'Nama Karyawan Yang Bertanggung Jawab',
                        'value' => function($data) {
                            // Asumsi Pasien adalah model di namespace yang sesuai
                            $karyawan = \app\models\Karyawan::findOne($data->karyawan_id);
                            if ($karyawan) {
                                return $karyawan->nama_karyawan . ' | ' . $karyawan->penugasan;
                            } else {
                                return 'Data tidak ditemukan';
                            }
                        }
                    ],
                    [
                        'label' => 'Nama Supplier (Perusahaan)',
                        'attribute' => 'nama_supplier',
                        'value' => function($data) {
                            // Asumsi Pasien adalah model di namespace yang sesuai
                            $supplier = \app\models\Supplier::findOne($data->supplier_id);
                            return $supplier ? $supplier->nama_perusahaan : 'Data tidak ditemukan';
                        }
                    ],
                ],
            ]) ?>
        </div>
    </div>

    </div>
</div>
