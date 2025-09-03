<?php
use app\models\Berobat;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use Mpdf\Mpdf;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Berobat Pasien</title>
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
        table {
            border-spacing: 0;
            border-collapse: collapse;
            width: 100%;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table th {
            background-color: #4CAF50;
            color: white;
            text-align: center;
        }
        table td {
            background-color: #f9f9f9;
        }
        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        table tr:hover {
            background-color: #e0e0e0;
        }
        h1 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
            color: #333;
        }
    </style>
</head>
<body>    
    <div class="container">
        <div class="berobat-Laporan mt-4 mb-4 p-4 border rounded shadow-sm">    
            <div class="header">
                <!-- Replace with your own logo if needed -->
                <h1><u>LAPORAN BEROBAT PASIEN</u></h1>
                <p>INOVA MEDIKA, 0223189861, dan inovamedika.career@gmail.com</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Antrian</th>
                        <th>Nama Pasien</th>
                        <th>Nama Dokter</th>
                        <th>Tanggal Berobat</th>
                        <th>Keluhan Pasien</th>
                        <th>Hasil Diagnosa</th>
                        <th>Penatalaksanaan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                foreach($dataProvider->getModels() as $berobats){ 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $berobats->kode_antrian ?></td>
                    <td><?= $berobats->pasien->nama_pasien  ?></td>
                    <td><?= $berobats->dokter->nama_dokter  ?></td>
                    <td><?= $berobats->tanggal_berobat ?></td>
                    <td><?= $berobats->keluhan_pasien ?></td>
                    <td><?= $berobats->hasil_diagnosa ?></td>
                    <td><?= $berobats->penatalaksanaan ?></td>
                </tr>
                <?php
                }
                ?>
                </tbody>
            </table>
            </div>   
        </div>
    </div>
</body>
</html>
