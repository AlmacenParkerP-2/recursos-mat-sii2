<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\SeleccionProveedor $model */

$this->title = 'Evaluación Inicial del Proveedor';
$this->params['breadcrumbs'][] = ['label' => 'Catálogo de Proveedores', 'url' => ['proveedor/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="seleccion-proveedor-create my-4">
    <div class="container p-0">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>
</div>
