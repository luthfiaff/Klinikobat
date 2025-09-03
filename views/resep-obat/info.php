<?php

use app\models\ResepObat;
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
/** @var app\models\ResepObatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'INFORMASI RESEP OBAT DOKTER';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="resep-dokter-info mt-4 mb-4 p-4 border rounded shadow-sm">

    <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'custom_id',
            [
                'header' => 'Nama Pasien Yang Berobat',
                'value' => function($data) {
                // $data adalah instance dari model Obat
                $berobat = $data->getBerobat()->one(); // Ambil data Berobat terkait
                $pasien = $berobat ? $berobat->getPasien()->one() : null; // Ambil Pasien dari Berobat
                return $pasien ? $pasien->nama_pasien : 'Nama Tidak Diketahui';
            }
            ],
            [
                'header' => 'Nama Obat',
                'value' => function($data) {
                    // Asumsi Dokter adalah model di namespace yang sesuai
                    $obat = \app\models\Obat::findOne($data->obat_id);
                    return $obat ? $obat->nama_obat : 'Data tidak ditemukan';
                }
            ],
            'keterangan_resep:ntext',
            'uang_berobat:ntext',
        ],
    ]); ?>
    </div>

    </div>
</div>
