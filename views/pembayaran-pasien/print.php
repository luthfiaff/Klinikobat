<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->kode_pembayaran;
$this->params['breadcrumbs'][] = ['label' => 'LAPORAN PEMBAYARAN PASIEN', 'url' => ['info']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="pembayaran-pasien-view">

    <div class="card">
        <div class="card-header">
            <h1 class="text-center"><?= Html::encode($this->title) ?></h1>
        </div>

        <div class="card-body">
            
            <div class="action-buttons">
                <?= Html::a('Download PDF', ['download-pdf', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <!-- Existing action buttons -->
            </div>

            <div class="details">
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        [
                            'label' => 'Kode Pembayaran',
                            'value' => function($data) {
                                return $data->kode_pembayaran;
                            },
                        ],
                        [
                            'label' => 'Kode Resep Obat / Uang Berobat Pasien',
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
                        'keterangan_pembayaran:ntext',
                    ],
                ]) ?>
            </div>
        </div>
    </div>

</div>

<style>
/* Styles for screen */
.card {
    border: 1px solid #ddd;
    border-radius: 8px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    max-width: 800px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.card-header {
    background-color: #007bff;
    color: white;
    padding: 15px;
    border-radius: 8px 8px 0 0;
    text-align: center;
}

.card-body {
    padding: 20px;
}

h1 {
    font-size: 28px;
    margin-bottom: 20px;
}

.action-buttons {
    margin-bottom: 20px;
}

.action-buttons .btn {
    margin-right: 10px;
}

.details {
    font-size: 16px;
}

.details .detail-view table {
    width: 100%;
    border-collapse: collapse;
}

.details .detail-view th, 
.details .detail-view td {
    padding: 8px;
    border-bottom: 1px solid #ddd;
}

.details .detail-view th {
    text-align: left;
}

/* Styles for print */
@media print {
    .card {
        box-shadow: none;
        margin: 0;
        border-radius: 0;
    }

    .card-header {
        background-color: #007bff;
        color: white;
        padding: 10px;
        border-radius: 0;
    }

    .card-body {
        padding: 10px;
    }

    h1 {
        font-size: 20px;
        margin-bottom: 10px;
    }

    .action-buttons {
        display: none; /* Hide action buttons for print */
    }

    .details .detail-view th, 
    .details .detail-view td {
        padding: 6px;
        border-bottom: 1px solid #000;
    }
}
</style>
