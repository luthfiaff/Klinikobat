<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Karyawan $model */

$this->title = $model->kode_karyawan;
$this->params['breadcrumbs'][] = ['label' => 'Master Karyawan', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="container">
    <div class="karyawan-view mt-4 mb-4 p-4 border rounded shadow-sm">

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
        <div class="karyawan-view mt-4 mb-4 p-4 border rounded shadow-sm">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'kode_karyawan:ntext',
                    'nama_karyawan:ntext',
                    'jabatan:ntext',
                    'penugasan:ntext',
                    'tingkatan:ntext',
                    'alamat:ntext',
                    'email:ntext',
                    'no_telepon:ntext',
                ],
            ]) ?>
        </div>
    </div>

    </div>
</div>
