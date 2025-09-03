<?php

namespace app\controllers;

use Yii;
use app\models\BeliObatAlkes;
use app\models\BeliObatAlkesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use Mpdf\Mpdf;

/**
 * BeliObatAlkesController implements the CRUD actions for BeliObatAlkes model.
 */
class BeliObatAlkesController extends Controller
{
    /**
     * @inheritDoc
     */

     public function actionExportPdf()
     {
         $searchModel = new BeliObatAlkesSearch();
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
        $pdf->Output('Obat_Alkes_' . $model->no_faktur . '.pdf', 'D'); // 'D' to download
        exit;
    }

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
     * Lists all BeliObatAlkes models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BeliObatAlkesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionInfo()
    {
        $searchModel = new BeliObatAlkesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('info', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single BeliObatAlkes model.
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
     * Creates a new BeliObatAlkes model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new BeliObatAlkes();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Data Pembelian Obat & Alkes Telah Dibuat.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing BeliObatAlkes model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data Pembelian Obat & Alkes Telah Diubah.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing BeliObatAlkes model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Data Pembelian Obat & Alkes Telah Dihapus.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the BeliObatAlkes model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return BeliObatAlkes the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = BeliObatAlkes::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
