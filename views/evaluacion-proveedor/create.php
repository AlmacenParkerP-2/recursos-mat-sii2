<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EvaluacionProveedor $model */

$this->title = 'Evaluación de Desempeño Operativo';
$this->params['breadcrumbs'][] = ['label' => 'Catálogo de Proveedores', 'url' => ['proveedor/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="evaluacion-proveedor-create my-4">
    <div class="container p-0">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>
</div>
