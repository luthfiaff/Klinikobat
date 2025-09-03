<?php

use app\models\Berobat;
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
/** @var app\models\BerobatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'INFORMASI BEROBAT PASIEN';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="berobat-info mt-4 mb-4 p-4 border rounded shadow-sm">

        <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

        <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

        <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            // 'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                
                'kode_antrian',
                [
                    'header' => 'Nama Pasien',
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
                'keluhan_pasien:ntext',
                'hasil_diagnosa:ntext',
                'penatalaksanaan:ntext',
            ],
        ]); ?>
        </div>

    </div>
</div>
