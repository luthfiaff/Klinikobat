<?php

use app\models\BeliObatAlkes;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->registerJsFile('https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerCssFile('https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css');

$this->registerJs("
    $(document).ready(function() {
        $('.table').DataTable({
            'paging': true,
            'searching': true,
            'info': false,
        });
    });
");

/** @var yii\web\View $this */
/** @var app\models\BeliObatAlkesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'INFORMASI PEMBELIAN OBAT & ALKES';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="beli-obat-alkes-index mt-4 mb-4 p-4 border rounded shadow-sm">

        <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>
        <br>
        <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

        <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'no_faktur:ntext',
                'tanggal_beli:ntext',
                'pembayaran_kas:ntext',
                [
                    'header' => 'Nama Barang',
                    'value' => function($data) {
                    // $data adalah instance dari model Obat
                    $gudang = $data->getGudang()->one(); // Ambil data gudang terkait
                    $obat = $gudang ? $gudang->getObat()->one() : null; // Ambil obat dari gudang
                    return $obat ? $obat->nama_obat : 'Nama Tidak Diketahui';
                }
                ],
                [
                    'header' => 'Nama Supplier (Perusahaan)',
                    'value' => function($data) {
                        // Asumsi Dokter adalah model di namespace yang sesuai
                        $supplier = \app\models\Supplier::findOne($data->supplier_id);
                        return $supplier ? $supplier->nama_perusahaan : 'Data tidak ditemukan';
                    }
                ],
                'jumlah_barang:ntext',
            ],
        ]); ?>
        </div>

    </div>
</div>
