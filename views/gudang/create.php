<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Gudang $model */

$this->title = 'Tambah Barang';
$this->params['breadcrumbs'][] = ['label' => 'Master Gudang', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
    <div class="gudang-create mt-4 mb-4 p-4 border rounded shadow-sm">

    <h1><center><b><?= Html::encode($this->title) ?></b></center></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

    </div>
</div>
