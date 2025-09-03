<?php

use app\models\Berobat;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BerobatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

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

$this->title = 'LAPORAN BEROBAT PASIEN';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="berobat-index mt-4 mb-4 p-4 border rounded shadow-sm">

        <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

        <p> 
            <?= Html::a('Export PDF', ['export-pdf'], ['class'=>'btn btn-success']); ?>  
        </p>

        <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

        <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            // 'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'header' => 'Kode Antrian',
                    'attribute' => 'kode_antrian'
                ],
                [
                    'header' => 'Nama Pasien',
                    'attribute' => 'nama_pasien',
                    'value' => function($data) {
                        // Asumsi Pasien adalah model di namespace yang sesuai
                        $pasien = \app\models\Pasien::findOne($data->pasien_id);
                        return $pasien ? $pasien->nama_pasien : 'Data tidak ditemukan';
                    }
                ],
                [
                    'header' => 'Nama Dokter',
                    'value' => function($data) {
                        // Asumsi Dokter adalah model di namespace yang sesuai
                        $dokter = \app\models\Dokter::findOne($data->nomor_induk_dokter);
                        return $dokter ? $dokter->nama_dokter : 'Data tidak ditemukan';
                    }
                ],
                'tanggal_berobat:ntext',
                // 'keluhan_pasien:ntext',
                // 'hasil_diagnosa:ntext',
                'penatalaksanaan:ntext',
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, Berobat $model, $key, $index, $column) {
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
