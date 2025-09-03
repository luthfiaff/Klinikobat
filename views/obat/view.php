<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Obat $model */

$this->title = $model->kode_obat;
$this->params['breadcrumbs'][] = ['label' => 'Master Obat', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="obat-view mt-4 mb-4 p-4 border rounded shadow-sm">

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
        <div class="obat-view mt-4 mb-4 p-4 border rounded shadow-sm">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'kode_obat',
                    'nama_obat:ntext',
                    'bentuk_obat:ntext',
                    'manfaat_obat:ntext',
                    'konsumsi:ntext',
                ],
            ]) ?>
        </div>
    </div>        

    </div>
</div>
