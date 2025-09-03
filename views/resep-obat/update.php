<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ResepObat $model */

$this->title = 'Ubah Data : ' . $model->custom_id;
$this->params['breadcrumbs'][] = ['label' => 'RESEP OBAT DOKTER', 'url' => ['info']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="container">
    <div class="resep-dokter-update mt-4 mb-4 p-4 border rounded shadow-sm">

    <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

    </div>
</div>
