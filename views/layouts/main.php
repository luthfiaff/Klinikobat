<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);

$this->registerCssFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css');
$this->registerJsFile('https://maxcdn.bootstrapcdn.com/bootstrap/5.1.3/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

$this->registerCssFile('@web/css/bootstrap.min.css');
$this->registerJsFile('@web/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => Yii::$app->name,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
    ]);
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ml-auto'],
        'items' => [
            ['label' => 'Home', 'url' => ['/site/index'], 'visible' => !Yii::$app->user->isGuest],
            
            ['label' => 'Master', 'url' => ['#'], 'visible'=> Yii::$app->user->can('adminAccess'), 'items' => [
                ['label' => 'Obat', 'url' => ['/obat/index']],
                ['label' => 'Dokter', 'url' => ['/dokter/index']],
                ['label' => '_________________'],
                ['label' => 'Supplier', 'url' => ['/supplier/index']],
                ['label' => 'Karyawan', 'url' => ['/karyawan/index']],
                ['label' => 'Gudang', 'url' => ['/gudang/index']],
            ]],

            ['label' => 'Transaksi', 'url' => ['#'], 'visible' => Yii::$app->user->can('adminAccess'), 'items' => [
                ['label' => 'Pendaftaran Pasien', 'url' => ['/pasien/create']],
                ['label' => '_________________________'],
                ['label' => 'Berobat Pasien', 'url' => ['/berobat/create']],
                ['label' => 'Resep Obat Dokter', 'url' => ['/resep-obat/create']],
                ['label' => 'Pembayaran Pasien', 'url' => ['/pembayaran-pasien/create']],
                ['label' => '_________________________'],
                ['label' => 'Pembelian Obat & Alkes', 'url' => ['/beli-obat-alkes/create']],
                ['label' => 'Kartu Stok Barang', 'url' => ['/kartu-stok/create']],
            ]],

            ['label' => 'Informasi', 'url' => ['#'], 'visible' => !Yii::$app->user->isGuest, 'items' => [
                ['label' => 'Informasi Data Pasien', 'url' => ['/pasien/info']],
                ['label' => '_________________________'],
                ['label' => 'Berobat Pasien', 'url' => ['/berobat/info']],
                ['label' => 'Resep Obat Dokter', 'url' => ['/resep-obat/info']],
                ['label' => 'Pembayaran Pasien', 'url' => ['/pembayaran-pasien/info']],
                ['label' => '_________________________'],
                ['label' => 'Pembelian Obat & Alkes', 'url' => ['/beli-obat-alkes/info']],
                ['label' => 'Kartu Stok Barang', 'url' => ['/kartu-stok/info']],
            ]],

            ['label' => 'Laporan', 'url' => ['#'], 'visible' => Yii::$app->user->can('adminAccess'), 'items' => [
                ['label' => 'Laporan Data Pasien', 'url' => ['/pasien/index']],
                ['label' => '_________________________'],
                ['label' => 'Berobat Pasien', 'url' => ['/berobat/index']],
                ['label' => 'Resep Obat Dokter', 'url' => ['/resep-obat/index']],
                ['label' => 'Pembayaran Pasien', 'url' => ['/pembayaran-pasien/index']],
                ['label' => '_________________________'],
                ['label' => 'Pembelian Obat & Alkes', 'url' => ['/beli-obat-alkes/index']],
                ['label' => 'Kartu Stok Barang', 'url' => ['/kartu-stok/index']],
            ]],
			
            // ['label' => 'About', 'url' => ['/site/about']],
            // ['label' => 'Contact', 'url' => ['/site/contact']],
            Yii::$app->user->isGuest
                ? ['label' => 'Login', 'url' => ['/site/login']]
                : '<li class="nav-item">'
                    . Html::beginForm(['/site/logout'])
                    . Html::submitButton(
                        'Logout (' . Yii::$app->user->identity->username . ')',
                        ['class' => 'nav-link btn btn-link logout']
                    )
                    . Html::endForm()
                    . '</li>'
        ]
    ]);
    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto py-3 bg-light">
    <div class="container">
        <div class="row text-muted">
            <div class="col-md-6 text-center text-md-start">&copy; My Company <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-end"><?= Yii::powered() ?></div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
