<?php

namespace app\controllers;

use Yii;
use app\models\KartuStok;
use app\models\KartuStokSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use Mpdf\Mpdf;

/**
 * KartuStokController implements the CRUD actions for KartuStok model.
 */
class KartuStokController extends Controller
{
    public function actionExportPdf()
     {
         $searchModel = new KartuStokSearch();
         $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
         $html = $this->renderPartial('_pdf',['dataProvider'=>$dataProvider]);
         $mpdf = new Mpdf;  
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
        $pdf->Output('Kartu_Stok_' . $model->kode_stok_barang . '.pdf', 'D'); // 'D' to download
        exit;
    }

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
     * Lists all KartuStok models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new KartuStokSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionInfo()
    {
        $searchModel = new KartuStokSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('info', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single KartuStok model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        // Temukan model berdasarkan ID
        $model = KartuStok::findOne($id);

        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Data tidak ditemukan.');
        }

        // Render tampilan laporan dengan data model
        return $this->render('view', [
            'model' => $model,
        ]);
        
        // return $this->render('view', [
        //     'model' => $this->findModel($id),
        // ]);
    }

    /**
     * Creates a new KartuStok model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new KartuStok();

        if ($this->request->isPost) {
        if ($model->load($this->request->post()) && $model->save()) {
            // Hitung sub_total
            $model->jumlah_stok = strval($model->jumlah_masuk - $model->jumlah_keluar);

                // Redirect atau proses lain setelah berhasil disimpan
                return $this->redirect(['view', 'id' => $model->id]);
                Yii::$app->session->setFlash('success', 'Kartu Stok Telah Dibuat.');
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing KartuStok model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            // Hitung sub_total
            $model->jumlah_stok = strval($model->jumlah_masuk - $model->jumlah_keluar);

            Yii::$app->session->setFlash('success', 'Kartu Stok Telah Diubah.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing KartuStok model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Kartu Stok Telah Dihapus.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the KartuStok model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return KartuStok the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = KartuStok::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
