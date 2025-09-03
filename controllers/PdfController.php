<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\KartuStok;
use Dompdf\Dompdf;

class PdfController extends Controller
{
    public function actionGenerate($id)
    {
        $model = KartuStok::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Data not found.');
        }

        // Initialize Dompdf
        $dompdf = new Dompdf();
        $html = $this->renderPartial('_pdf', ['model' => $model]);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output the generated PDF (1 = download and 0 = preview)
        $dompdf->stream('Kartu_Stok_'.$model->kode_stok_barang.'.pdf', ['Attachment' => 0]);
    }
}
