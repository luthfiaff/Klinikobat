<?php

use app\models\Dokter;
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
/** @var app\models\DokterSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Master Dokter';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="dokter-index mt-4 mb-4 p-4 border rounded shadow-sm">
        
        <h1 class="text-center"><b><?= Html::encode($this->title) ?></b></h1>
        
        <p>
            <?= Html::a('Tambah Dokter', ['create'], ['class' => 'btn btn-primary']) ?>
        </p>
    
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    
    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            // 'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-striped table-bordered'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                
                'nomor_induk',
                'nama_dokter:ntext',
                'spesialis:ntext',
                'no_telepon:ntext',
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, Dokter $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'nomor_induk' => $model->nomor_induk]);
                    }
                ],
            ],
        ]); ?>
    </div>
    
    </div>
</div>
