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
$this->registerCssFile(Yii::$app->request->baseUrl . '/css/output.css', [
    'depends' => [\yii\web\YiiAsset::class],
]);
$isLoginPage = Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'login';

?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <title><?= Html::encode($this->title) ?></title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php $this->head() ?>
    <?= Html::csrfMetaTags() ?>
</head>

<body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <!-- <?php if (!$isLoginPage): ?>
        <header id="header">
            <?php
                $brandLabel = '';
                $sesiId = '';
                $kodesoal = '';

                if (isset($this->params['soal']) && $this->params['soal']) {
                    $soal = $this->params['soal'];
                    if ($soal->matakuliah) {
                        $brandLabel = Html::encode($soal->matakuliah->nama);
                        $sesiId = Html::encode($soal->jadwal->sesi);
                        $kodesoal = Html::encode($soal->kode_soal);
                    }
                }
                NavBar::begin([
                    'brandLabel' => $brandLabel,
                    'brandUrl' => Yii::$app->homeUrl,
                    'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top'],
                ]);
                $menuItems = [];
                if ($sesiId) {
                    $menuItems[] = '<li class="nav-item">'
                        . '<span class="nav-link">Sesi: ' . Html::encode($sesiId) . '</span>'
                        . '</li>';
                    $menuItems[] = '<li class="nav-item">'
                        . '<span class="nav-link">Kode Soal: ' . Html::encode($kodesoal) . '</span>'
                        . '</li>';
                }
                if (Yii::$app->user->isGuest) {
                    $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
                } else {
                    $menuItems[] =
                        '<li class="nav-item">'
                        . Html::beginForm(['/site/logout'], 'post')
                        . Html::submitButton(
                            'Logout (' . Html::encode(Yii::$app->user->identity->nim)
                                . ' / Semester ' . Html::encode(Yii::$app->user->identity->semester) . ')',
                            ['class' => 'btn btn-link nav-link']
                        )
                        . Html::endForm()
                        . '</li>';
                }
                echo Nav::widget([
                    'options' => ['class' => 'navbar-nav ms-auto'],
                    'items' => $menuItems,
                ]);

                NavBar::end();
            ?>
        </header>
    <?php endif; ?> -->




    <main id="main" class="flex-shrink-0" role="main">
        <div class="bg-gray-50">
            <?php if (!empty($this->params['breadcrumbs'])): ?>
                <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
            <?php endif ?>
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    </main>

    <!-- <footer id="footer" class="mt-auto py-3 bg-light">
        <div class="container">
            <div class="row text-muted">
                <div class="col-md-6 text-center text-md-start">&copy; My Company <?= date('Y') ?></div>
                <div class="col-md-6 text-center text-md-end"><?= Yii::powered() ?></div>
            </div>
        </div>
    </footer> -->

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>