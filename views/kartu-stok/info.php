<?php

use app\models\KartuStok;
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
/** @var app\models\KartuStokSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'INFORMASI KARTU STOK BARANG';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="kartu-stok-info mt-4 mb-4 p-4 border rounded shadow-sm">

        <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>
        <br>
        <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

        <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                'kode_stok_barang:ntext',
                [
                    'header' => 'Barang (Gudang)',
                    'value' => function($data) {
                        $gudangs = \app\models\Gudang::findOne($data->gudang_id);
                        if ($gudangs) {
                            return $gudangs->obat->nama_obat . ' | ' . $gudangs->jumlah_barang;
                        } else {
                            return 'Data tidak ditemukan';
                        }
                    },
                ],
                [
                    'header' => 'Barang Pembelian',
                    'value' => function($data) {
                        $obatalkes = \app\models\BeliObatAlkes::findOne($data->id);
                        if ($obatalkes) {
                            $gudang = $obatalkes->gudang;
                            if ($gudang && $gudang->obat) {
                                return $gudang->obat->nama_obat . ' | ' . $obatalkes->jumlah_barang;
                            } else {
                                return 'Gudang atau Obat tidak ditemukan';
                            }
                        } else {
                            return 'Data tidak ditemukan';
                        }
                    },
                ],
                'tanggal_masuk:ntext',
                'tanggal_keluar:ntext',
                'jumlah_masuk:ntext',
                'jumlah_keluar:ntext',
                'jumlah_stok:ntext',
                'deskripsi:ntext',
                'catatan:ntext',
                
            ],
        ]); ?>
        </div>

    </div>
</div>
