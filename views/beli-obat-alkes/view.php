<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\BeliObatAlkes $model */

$this->title = $model->no_faktur;
$this->params['breadcrumbs'][] = ['label' => 'PEMBELIAN OBAT & ALKES', 'url' => ['info']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="beli-obat-alkes-view mt-4 mb-4 p-4 border rounded shadow-sm">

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
            <div class="beli-obat-alkes-view mt-4 mb-4 p-4 border rounded shadow-sm">
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'no_faktur:ntext',
                        'tanggal_beli:ntext',
                        'pembayaran_kas:ntext',
                        [
                            'label' => 'Nama Barang',
                            'value' => function($data) {
                            // $data adalah instance dari model Obat
                            $gudang = $data->getGudang()->one(); // Ambil data gudang terkait
                            $obat = $gudang ? $gudang->getObat()->one() : null; // Ambil obat dari gudang
                            return $obat ? $obat->nama_obat : 'Nama Tidak Diketahui';
                        }
                        ],
                        [
                            'label' => 'Nama Supplier (Perusahaan)',
                            'value' => function($data) {
                                // Asumsi Dokter adalah model di namespace yang sesuai
                                $supplier = \app\models\Supplier::findOne($data->supplier_id);
                                return $supplier ? $supplier->nama_perusahaan : 'Data tidak ditemukan';
                            }
                        ],
                        'jumlah_barang:ntext',
                    ],
                ]) ?>
            </div>
        </div>

    </div>
</div>
