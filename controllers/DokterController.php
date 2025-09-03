<?php

namespace app\controllers;

use Yii;
use app\models\Dokter;
use app\models\DokterSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * DokterController implements the CRUD actions for Dokter model.
 */
class DokterController extends Controller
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
                        'actions' => ['index', 'view'], 
                        'roles' => ['@'], 
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update'],
                        'roles' => ['adminAccess'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'delete'],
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
     * Lists all Dokter models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new DokterSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Dokter model.
     * @param int $nomor_induk Nomor Induk
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($nomor_induk)
    {
        return $this->render('view', [
            'model' => $this->findModel($nomor_induk),
        ]);
    }

    /**
     * Creates a new Dokter model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Dokter();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Data Dokter Telah Berhasil Ditambah.');
                return $this->redirect(['view', 'nomor_induk' => $model->nomor_induk]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Dokter model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $nomor_induk Nomor Induk
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($nomor_induk)
    {
        $model = $this->findModel($nomor_induk);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data Dokter Telah Berhasil Diubah.');
            return $this->redirect(['view', 'nomor_induk' => $model->nomor_induk]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Dokter model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $nomor_induk Nomor Induk
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($nomor_induk)
    {
        $this->findModel($nomor_induk)->delete();
        Yii::$app->session->setFlash('success', 'Data Dokter Telah Berhasil Dihapus.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the Dokter model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $nomor_induk Nomor Induk
     * @return Dokter the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($nomor_induk)
    {
        if (($model = Dokter::findOne(['nomor_induk' => $nomor_induk])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
