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
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <style>
        .bg-tecnm { background-color: #7A1C31 !important; } /* Guinda Institucional */
        .navbar-dark .navbar-nav .nav-link { color: rgba(255,255,255,.8) !important; font-weight: 500; }
        .navbar-dark .navbar-nav .nav-link:hover { color: #fff !important; }
        .footer { background-color: #1B1B1B; color: #ccc; }
        .card-header-tecnm { background-color: #1B396A; color: white; font-weight: bold; } /* Azul Secundario */
    </style>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => 'SII2 - RECURSOS MATERIALES (TECNM)',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar navbar-expand-md navbar-dark bg-tecnm fixed-top']
    ]);
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto'],
        'items' => [
            ['label' => 'Inicio', 'url' => ['/site/index']],
            ['label' => 'Proveedores', 'url' => ['/proveedor/index']],
            ['label' => 'Formatos de Selección', 'url' => ['/formato-seleccion/index']],
        ],
    ]);
    NavBar::end();
    ?>
</header>

<main id="main" class="flex-shrink-0" role="main" style="margin-top: 70px;">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="footer mt-auto py-3">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-center text-md-start">&copy; Instituto Tecnológico de Matamoros <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-end">Sistema de Gestión Institucional (SII2)</div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
