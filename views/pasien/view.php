<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Pasien $model */

$this->title = $model->nama_pasien;
$this->params['breadcrumbs'][] = ['label' => 'PASIEN', 'url' => ['info']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container">
    <div class="pasien-view mt-4 mb-4 p-4 border rounded shadow-sm">

    <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

    <p>
        <?= Html::a('Ubah', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Hapus', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>
    
    <div class="container">
        <div class="pasien-view mt-4 mb-4 p-4 border rounded shadow-sm">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'nama_pasien:ntext',
                    'ktp:ntext',
                    'jenis_kelamin:ntext',
                    'agama:ntext',
                    'alamat:ntext',
                    'tempat_lahir:ntext',
                    'tanggal_lahir:ntext',
                    'status:ntext',
                    'pendidikan:ntext',
                    'no_telepon:ntext',
                    'email:ntext',
                ],
            ]) ?>
        </div>
    </div>
    
    </div>
</div>
