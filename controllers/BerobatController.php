<?php

namespace app\controllers;

use yii;
use app\models\Pasien;
use app\models\PasienSearch;
use app\models\Dokter;
use app\models\DokterSearch;
use app\models\Berobat;
use app\models\BerobatSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use Mpdf\Mpdf;
use yii\filters\AccessControl;

/**
 * BerobatController implements the CRUD actions for Berobat model.
 */
class BerobatController extends Controller
{
    /**
     * @inheritDoc
     */

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['info', 'view'], 
                        'roles' => ['@'], 
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'export-pdf', 'download-pdf', 'print'],
                        'roles' => ['adminAccess'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'delete', 'export-pdf', 'download-pdf', 'print'],
                        'roles' => ['adminAccess'], 
                    ],
                    [
                        'allow' => false,
                        'roles' => ['?'], 
                    ],
                ],
            ],
        ];
    }

    /**
     * Lists all Berobat models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BerobatSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionInfo()
    {
        $searchModel = new BerobatSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('info', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Berobat model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Berobat model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Berobat();

        // Mengambil data pasien dari model Pasien & Dokter
        $pasien = Pasien::find()->all();
        $dokter = Dokter::find()->all();

        // Jika form disubmit dan valid, simpan model dan redirect
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data Berobat Pasien Telah Dibuat.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        // Render view dengan data yang diperlukan
        return $this->render('create', [
            'model' => $model,
            'pasien' => $pasien, // Pastikan ini dipassing ke view
            'dokter' => $dokter, // Pastikan ini dipassing ke view
        ]);
    }

    /**
     * Updates an existing Berobat model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data Berobat Pasien Telah Diubah.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Berobat model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Data Berobat Pasien Telah Dihapus.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the Berobat model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Berobat the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Berobat::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionExportPdf()
    {
        $searchModel = new BerobatSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $html = $this->renderPartial('_pdf',['dataProvider'=>$dataProvider]);
        $mpdf=new mPDF;  
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
        $mpdf->WriteHTML($html);
        $mpdf->Output();
        exit;
    }

    public function actionPrint($id)
    {
        $model = $this->findModel($id);

        // Render view untuk cetak
        return $this->renderPartial('print', [
            'model' => $model,
        ]);
    }

    public function actionDownloadPdf($id)
    {
        $model = $this->findModel($id);

        $content = $this->renderPartial('print', [
            'model' => $model,
        ]);

        $pdf = new mPDF();
        $pdf->WriteHTML($content);
        $pdf->Output('Berobat_Pasien_' . $model->kode_antrian . '.pdf', 'D'); // 'D' to download
        exit;
    }
}
