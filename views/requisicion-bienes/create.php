<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\RequisicionBienes $model */

$this->title = 'Generar Requisición de Bienes y Servicios';
$this->params['breadcrumbs'][] = ['label' => 'Catálogo de Proveedores', 'url' => ['proveedor/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicion-bienes-create my-4">
    <div class="container p-0">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>
</div>
