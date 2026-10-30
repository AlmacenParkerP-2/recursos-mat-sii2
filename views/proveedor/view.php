<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\SeleccionProveedor;

/** @var yii\web\View $this */
/** @var app\models\Proveedor $model */

$this->title = $model->nombre_empresa;
$this->params['breadcrumbs'][] = ['label' => 'Proveedores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

// Buscar si este proveedor ya tiene el formato de selección lleno en tu tabla real
$formato1 = SeleccionProveedor::findOne(['proveedor_id' => $model->id]);
?>
<div class="proveedor-view">

    <div class="card my-4 shadow-sm">
        <div class="card-header card-header-tecnm d-flex justify-content-between align-items-center">
            <span>Ficha Institucional del Proveedor</span>
            <div>
                <?= Html::a('Editar Datos', ['update', 'id' => $model->id], ['class' => 'btn btn-warning btn-sm']) ?>
                <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => '¿Estás seguro de eliminar este proveedor y todo su historial?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'nombre_empresa',
                    'rfc',
                    'domicilio',
                    'telefono',
                    'correo_electronico:email',
                    'contacto_comercial',
                    [
                        'attribute' => 'estatus',
                        'format' => 'raw',
                        'value' => function($model) {
                            return '<span class="badge bg-info">' . $model->estatus . '</span>';
                        }
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <!-- SECCIÓN DE SEGUIMIENTO DE FORMATOS (FLUJO SECUENCIAL) -->
    <div class="card my-4 shadow-sm border-warning">
        <div class="card-header bg-light text-dark font-weight-bold">
            📋 Flujo del Sistema de Gestión de Calidad (Formatos SGI)
        </div>
        <div class="card-body">
            <div class="row text-center">
                
                <!-- PASO 1: Selección (FO-01) -->
                <div class="col-md-3">
                    <h5 class="fw-bold">Paso 1: Selección (FO-01)</h5>
                    <?php if (!$formato1): ?>
                        <p class="text-muted small">No se ha evaluado comercialmente.</p>
                        <?= Html::a('Evaluar Registro', ['seleccion-proveedor/create', 'proveedor_id' => $model->id], ['class' => 'btn btn-primary btn-sm']) ?>
                    <?php else: ?>
                        <p class="text-success font-weight-bold mb-1">✓ Completado</p>
                        <p class="small">Puntos: <strong><?= isset($formato1->total_puntos) ? $formato1->total_puntos : $formato1->total ?></strong></p>
                        <?= Html::a('Ver Formato', ['seleccion-proveedor/view', 'id' => $formato1->id], ['class' => 'btn bg-secondary text-white btn-sm']) ?>
                    <?php endif; ?>
                </div>

                <!-- PASO 2: Evaluación Continua (FO-02) -->
                <div class="col-md-3 opacity-50">
                    <h5 class="fw-bold">Paso 2: Evaluación (FO-02)</h5>
                    <p class="text-danger small">Bloqueado hasta completar Paso 1</p>
                    <button class="btn btn-warning btn-sm" disabled>Iniciar FO-02</button>
                </div>

                <!-- PASO 3: Requisiciones (FO-03) -->
                <div class="col-md-3 opacity-50">
                    <h5 class="fw-bold">Paso 3: Requisición (FO-03)</h5>
                    <p class="text-danger small">Bloqueado</p>
                </div>

                <!-- PASO 4: Catálogo Final (FO-04) -->
                <div class="col-md-3 opacity-50">
                    <h5 class="fw-bold">Paso 4: Catálogo (FO-04)</h5>
                    <p class="text-danger small">Bloqueado</p>
                </div>

            </div>
        </div>
    </div>
</div>
