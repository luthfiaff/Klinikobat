<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\ResepObat;
use app\models\Obat;
use app\models\Berobat;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['login'], // Allow access to the login action without authentication
                        'roles' => ['?'], // Guest users
                    ],
                    [
                        'allow' => true,
                        'actions' => ['error'], // Allow access to the error action without authentication
                        'roles' => ['@'], // Authenticated users
                    ],
                    [
                        'allow' => true,
                        'roles' => ['@'], // Authenticated users
                    ],
                ],
            ],
        ];    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $DB = Yii::$app->db;
        // Sample data extraction
        $nama_obat = [];
        $total = [];
        $nama_dokter = [];
        $totalpenanganan = [];

        // Fetching data (example query, adjust based on your actual model and query)
        $obatList = ResepObat::find()->all();
        $dokterList = ResepObat::find()->all();

        foreach ($obatList as $obats) {
            $nama_obat[] = $obats->obat->nama_obat;  // Extracting property 'nama'
            $total[] = $obats->obat_id;    // Extracting property 'jumlah'
        }

        foreach ($dokterList as $dokters) {
            $nama_dokter[] = $dokters->berobat->dokter->nama_dokter;  // Extracting property 'nama'
            $totalpenanganan[] = $dokters->berobat_id;    // Extracting property 'jumlah'
        }

        // Ensure the data is not empty or has duplicates if needed
        $uniqueData = array_unique($nama_obat);
        $uniqueTotals = array();
        // Ensure the data is not empty or has duplicates if needed
        $uniqueData1 = array_unique($nama_dokter);
        $uniqueTotals1 = array();

        foreach ($uniqueData as $item) {
            $key = array_search($item, $nama_obat);
            $uniqueTotals[] = $total[$key];
        }

        foreach ($uniqueData1 as $item1) {
            $key1 = array_search($item1, $nama_dokter);
            $uniqueTotals1[] = $totalpenanganan[$key1];
        }
        
        return $this->render('index', compact('uniqueData', 'uniqueTotals', 'uniqueData1', 'uniqueTotals1'));
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
