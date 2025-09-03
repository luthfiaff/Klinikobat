<?php

use app\models\Obat;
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
/** @var app\models\ObatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Master Obat';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="obat-index mt-4 mb-4 p-4 border rounded shadow-sm">
        
        <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

        <p>
            <?= Html::a('Tambah Obat', ['create'], ['class' => 'btn btn-primary']) ?>
        </p>
        
        <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    
        <div class="table-responsive">
            <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                
                'kode_obat',
                'nama_obat:ntext',
                'bentuk_obat:ntext',
                'manfaat_obat:ntext',
                'konsumsi:ntext',
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, Obat $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'id' => $model->id]);
                    }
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
