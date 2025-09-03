<?php

/** @var yii\web\View $this */
use dosamigos\chartjs\ChartJs;
use yii\web\AssetBundle;
use yii\web\JsExpression;
use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Pasien;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\models\PasienSearch;
use app\models\PembayaranPasien;
use app\models\PembayaranPasienSearch;

$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js');
$this->registerJsFile('@web/js/dashboard.js');
$this->registerCssFile('@web/css/dashboard.css');

$totalPasien = Yii::$app->db->createCommand('SELECT COUNT(*) FROM pasien')->queryScalar();
$totalBerobat = Yii::$app->db->createCommand('SELECT COUNT(*) FROM berobat')->queryScalar();
$totalResepObat = Yii::$app->db->createCommand('SELECT COUNT(*) FROM resep_obat')->queryScalar();
$totalPembayaranPasien = Yii::$app->db->createCommand('SELECT COUNT(*) FROM pembayaran_pasien')->queryScalar();

$searchModel = new PasienSearch();
$searchModel1 = new PembayaranPasienSearch();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$dataProvider1 = $searchModel1->search(Yii::$app->request->queryParams);

$this->title = 'Klinik Obat';
?>
<div class="site-index">

    <body>
    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
            <h1 class="display-4">DASHBOARD KLINIK OBAT</h1>

            <p class="lead">SELAMAT DATANG DI KLINIK OBAT!</p>

    </div>    
    <div id="total-dashboard">
        <div class="total-container">
            <div class="total">
                <h5>Total Pasien</h5>
                <h2><?php echo Html::encode($totalPasien); ?></h2>
            </div>
        </div>
        <div class="total-container">
            <div class="total">
                <h5>Total Berobat</h5>
                <h2><?php echo Html::encode($totalBerobat); ?></h2>
            </div>
        </div>
        <div class="total-container">
            <div class="total">
                <h5>Total Resep Obat</h5>
                <h2><?php echo Html::encode($totalResepObat); ?></h2>
            </div>
        </div>
        <div class="total-container">    
            <div class="total">
                <h5>Total Pembayaran</h5>
                <h2><?php echo Html::encode($totalPembayaranPasien); ?></h2>
            </div>
        </div>
    </div>
    </body>
    <br><br>

    <div class="row">
        <!-- pie -->
        <div class="col-6">
        <center><p class="lead">DATA OBAT YANG SUDAH DIAMBIL</p></center>
            <?= ChartJs::widget([
            'type' => 'pie',
            'options' => [
                'height' => 200,
                'width' => 400
            ],
            'data' => [
                'labels' => $uniqueData,
                'datasets' => [
                    [
                        'label' => "BERAPA % OBAT YANG SUDAH DIAMBIL",
                        'backgroundColor' => [
                        'rgba(255, 99, 132)',
                        'rgba(255, 159, 64)',
                        'rgba(255, 205, 86)',
                        'rgba(75, 192, 192)',
                        ],
                        'pointHoverBorderColor' => "rgba(255,99,132,1)",
                        'hoverOffset' => '4',
                        'data' => $uniqueTotals
                    ]
                ]
            ]
            ]);
            ?>
    </div>
    <!-- bar -->
    <div class="col-6">
    <center><p class="lead">DATA DOKTER YANG MENANGANI PASIEN</p></center>
            <?= ChartJs::widget([
            'type' => 'bar',
            'options' => [
                'height' => 200,
                'width' => 400
            ],
            'data' => [
                'labels' => $uniqueData1,
                'datasets' => [
                    [
                        'label' => "Data Berobat Pasien",
                        'backgroundColor' => [
                        'rgba(255, 99, 132)',
                        'rgba(255, 159, 64)',
                        'rgba(255, 205, 86)',
                        'rgba(75, 192, 192)',
                        'rgba(54, 162, 235)',
                        'rgba(153, 102, 255)',
                        'rgba(201, 203, 207)'
                        ],
                        'borderColor' => [
                            'rgb(255, 99, 132)',
                            'rgb(255, 159, 64)',
                            'rgb(255, 205, 86)',
                            'rgb(75, 192, 192)',
                            'rgb(54, 162, 235)',
                            'rgb(153, 102, 255)',
                            'rgb(201, 203, 207)'
                          ],
                        'pointHoverBorderColor' => "rgba(255,99,132,1)",
                        'data' => $uniqueTotals1
                    ]
                ]
            ]
        ]);
        ?>
    </div>
    
    <div class="col-6">
    <br><br><br>
    <center><p class="lead">DATA PASIEN YANG TELAH TERDAFTAR</p></center>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'nama_pasien:ntext',
            'ktp:ntext',
            'email:ntext',
        ],
        'layout' => "{items}\n{pager}",

        'options' => [
            'class' => 'table-responsive', // Menambahkan class responsive pada container tabel
        ],

        'pager' => [
            'class' => \yii\widgets\LinkPager::class,
            'options' => ['class' => 'pagination'],
            'linkOptions' => ['class' => 'page-link'],
            'activePageCssClass' => 'active',
            'disabledPageCssClass' => 'disabled',
            'prevPageLabel' => '«',
            'nextPageLabel' => '»',
        ],
    ]); ?>
    </div>

    <div class="col-6">
    <br><br><br>
    <center><p class="lead">DATA PEMBAYARAN PASIEN</p></center>
    <?= GridView::widget([
        'dataProvider' => $dataProvider1,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'header' => 'Kode / Total Pembayaran',
                'value' => function($data) {
                    // Asumsi Pasien adalah model di namespace yang sesuai
                    $resep = \app\models\ResepObat::findOne($data->resep_obat_id);
                    if ($resep) {
                        return $resep->custom_id . ' - ' . $resep->uang_berobat;
                    } else {
                        return 'Data tidak ditemukan';
                    }
                }
            ],
            'pembayaran:ntext',
            'tanggal_pembayaran:ntext',
            [
                'attribute' => 'keterangan_pembayaran',
                'value' => function ($model) {
                    return $model->getStatusLabel();
                },
                'format' => 'text',
            ],
        ],
        'layout' => "{items}\n{pager}",

        'options' => [
            'class' => 'table-responsive', // Menambahkan class responsive pada container tabel
        ],

        'pager' => [
            'class' => \yii\widgets\LinkPager::class,
            'options' => ['class' => 'pagination'],
            'linkOptions' => ['class' => 'page-link'],
            'activePageCssClass' => 'active',
            'disabledPageCssClass' => 'disabled',
            'prevPageLabel' => '«',
            'nextPageLabel' => '»',
        ],
    ]); ?>
    </div>
    </div>
</div>
