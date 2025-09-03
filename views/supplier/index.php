<?php

use app\models\Supplier;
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
/** @var app\models\SupplierSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Master Supplier';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="supplier-index mt-4 mb-4 p-4 border rounded shadow-sm">
        
        <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

        <p>
            <?= Html::a('Tambah Supplier', ['create'], ['class' => 'btn btn-primary']) ?>
        </p>
        
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
    
    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            // 'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                
            'kode_supplier:ntext',
            'nama_perusahaan:ntext',
            'alamat:ntext',
            'no_telepon:ntext',
            'email_supplier:ntext',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Supplier $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>
    </div>
    
    </div>
</div>
