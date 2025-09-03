<?php
use app\models\BeliObatAlkes;
use app\models\Gudang;
use yii\helpers\Html;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kartu Stok Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            padding: 2cm;
            margin: auto;
            max-width: 1000px;
            background-color: #ffffff;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            max-width: 100px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0 20px;
            font-size: 14px;
            color: #666;
        }
        .card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 15px;
        }
        .card h2 {
            font-size: 18px;
            margin: 0 0 10px;
            color: #333;
        }
        .card p {
            margin: 5px 0;
            color: #666;
        }
        .card-header {
            font-weight: bold;
        }
    </style>
</head>
<body>    
    <div class="container">
        <div class="kartu-stok-laporan mt-4 mb-4 p-4 border rounded shadow-sm">
            <div class="header">
                <!-- Replace with your own logo if needed -->
                <h1><u>LAPORAN KARTU STOK BARANG</u></h1>
                <p>INOVA MEDIKA, 0223189861, dan inovamedika.career@gmail.com</p>
            </div>
            <?php
            $no = 1;
            foreach ($dataProvider->getModels() as $data) {
                $gudang = Gudang::findOne($data->gudang_id);
                $obatalkes = BeliObatAlkes::findOne($data->id);
            ?>
            <div class="card">
                <h2>Kartu Stok Barang No <?= $no++ ?></h2>
                <p><span class="card-header">Kode Stok Barang:</span> <?= $data->kode_stok_barang ?></p>
                <p><span class="card-header">Gudang Barang (Jumlah Barang):</span> <?= $gudang ? $gudang->obat->nama_obat . ' | ' . $gudang->jumlah_barang : 'Data tidak ditemukan' ?></p>
                <p><span class="card-header">Pembelian Barang (Jumlah Barang):</span> <?= $obatalkes ? ($obatalkes->gudang && $obatalkes->gudang->obat ? $obatalkes->gudang->obat->nama_obat : 'Gudang atau Obat tidak ditemukan') . ' | ' . $obatalkes->jumlah_barang : 'Data tidak ditemukan' ?></p>
                <p><span class="card-header">Tanggal Masuk:</span> <?= $data->tanggal_masuk ?></p>
                <p><span class="card-header">Tanggal Keluar:</span> <?= $data->tanggal_keluar ?></p>
                <p><span class="card-header">Jumlah Masuk:</span> <?= $data->jumlah_masuk ?></p>
                <p><span class="card-header">Jumlah Keluar:</span> <?= $data->jumlah_keluar ?></p>
                <p><span class="card-header">Jumlah Stok:</span> <?= $data->jumlah_stok ?></p>
                <p><span class="card-header">Deskripsi:</span> <?= $data->deskripsi ?></p>
                <p><span class="card-header">Catatan:</span> <?= $data->catatan ?></p>
            </div>
            <?php
            }
            ?>
        </div> 
    </div>  
</body>
</html>
