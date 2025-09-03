<?php

use app\models\KartuStok;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->registerJsFile('https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerCssFile('https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
$this->registerCssFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css');
$this->registerJsFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

$this->registerJs("
    $(document).ready(function() {
        $('.table').DataTable({
            'paging': true,
            'searching': true,
            'info': true,
            'lengthChange': true,
            'pageLength': 10,
            'ordering': true,
            'responsive': true
        });
    });
");

/** @var yii\web\View $this */
/** @var app\models\KartuStokSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'LAPORAN KARTU STOK BARANG';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="kartu-stok-index mt-4 mb-4 p-4 border rounded shadow-sm">

        <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

        <p> 
            <?= Html::a('Export PDF', ['export-pdf'], ['class'=>'btn btn-success']); ?>  
        </p>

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
                // 'jumlah_masuk:ntext',
                // 'jumlah_keluar:ntext',
                // 'jumlah_stok:ntext',
                // 'deskripsi:ntext',
                // 'catatan:ntext',
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, KartuStok $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'id' => $model->id]);
                    },
                    'template' => '{view} {update} {delete} {print}', // Tambahkan template print
                    'buttons' => [
                        'print' => function ($url, $model, $key) {
                            return Html::a(
                                '<i class="fa fa-print"></i>', // Ganti dengan Font Awesome
                                ['print', 'id' => $model->id],
                                ['title' => 'Print', 'data-pjax' => 0, 'class' => 'btn btn-default']
                            );
                        },
                    ],
                ],
            ],
        ]); ?>
        </div>

    </div>
</div>
