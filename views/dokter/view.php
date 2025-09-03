<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Dokter $model */

$this->title = $model->nomor_induk;
$this->params['breadcrumbs'][] = ['label' => 'Master Dokter', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="container">
    <div class="dokter-view mt-4 mb-4 p-4 border rounded shadow-sm">

    <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

    <p>
        <?= Html::a('Ubah', ['update', 'nomor_induk' => $model->nomor_induk], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Hapus', ['delete', 'nomor_induk' => $model->nomor_induk], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <div class="container">
        <div class="dokter-view mt-4 mb-4 p-4 border rounded shadow-sm">
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'nomor_induk',
            'nama_dokter:ntext',
            'spesialis:ntext',
            'no_telepon:ntext',
        ],
    ]) ?>
        </div>
    </div>    

    </div>
</div>
