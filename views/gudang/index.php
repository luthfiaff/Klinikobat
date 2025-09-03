<?php

use app\models\Gudang;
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
            'info': true,
            'lengthChange': true,
            'pageLength': 10,
            'ordering': true,
            'responsive': true
        });
    });
");

/** @var yii\web\View $this */
/** @var app\models\GudangSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Master Gudang';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="gudang-index mt-4 mb-4 p-4 border rounded shadow-sm">

    <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

    <p>
        <?= Html::a('Tambah Barang', ['create'], ['class' => 'btn btn-primary']) ?>
    </p>
    <br>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'kode_barang:ntext',
            [
                'header' => 'Nama Barang',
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
                'header' => 'Nama Karyawan',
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
                'header' => 'Nama Supplier',
                'attribute' => 'nama_supplier',
                'value' => function($data) {
                    // Asumsi Pasien adalah model di namespace yang sesuai
                    $supplier = \app\models\Supplier::findOne($data->supplier_id);
                    return $supplier ? $supplier->nama_perusahaan : 'Data tidak ditemukan';
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Gudang $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>
    </div>

    </div>
</div>
