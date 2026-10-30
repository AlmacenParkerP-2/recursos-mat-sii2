<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\SeleccionProveedor;
use app\models\EvaluacionProveedor;
use app\models\RequisicionBienes;

/** @var yii\web\View $this */
/** @var app\models\Proveedor $model */

$this->title = $model->nombre_empresa;
$this->params['breadcrumbs'][] = ['label' => 'Proveedores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

// Consultar existencias de formatos en la BD
$formato1 = \app\models\SeleccionProveedor::findOne(['proveedor_id' => $model->id]);
$formato2 = \app\models\EvaluacionProveedor::findOne(['proveedor_id' => $model->id]);
$formato3 = \app\models\RequisicionBienes::findOne(['proveedor_id' => $model->id]);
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
                        'confirm' => '¿Estás seguro de eliminar este proveedor?',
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
                    [
                        'attribute' => 'estatus',
                        'format' => 'raw',
                        'value' => function($model) {
                            return '<span class="badge bg-info fs-6">' . $model->estatus . '</span>';
                        }
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <!-- SECCIÓN DE SEGUIMIENTO DE FORMATOS -->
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
                        <p class="small mb-2">Puntos: <strong><?= $formato1->total_puntos ?></strong></p>
                        <?= Html::a('Ver FO-01', ['seleccion-proveedor/view', 'id' => $formato1->id], ['class' => 'btn bg-secondary text-white btn-sm']) ?>
                    <?php endif; ?>
                </div>


                <!-- PASO 2 -->
                <div class="col-md-3 <?= !$formato1 ? 'opacity-50' : '' ?>">
                    <h5 class="fw-bold">Paso 2: Evaluación (FO-02)</h5>
                    <?php if (!$formato1): ?>
                        <p class="text-danger small">Bloqueado</p>
                    <?php elseif (!$formato2): ?>
                        <p class="text-warning small">Listo para evaluar.</p>
                        <?= Html::a('Evaluar Desempeño', ['evaluacion-proveedor/create', 'proveedor_id' => $model->id], ['class' => 'btn btn-warning btn-sm text-white']) ?>
                    <?php else: ?>
                        <p class="text-success font-weight-bold mb-1">✓ Completado</p>
                        <?= Html::a('Ver FO-02', ['evaluacion-proveedor/view', 'id' => $formato2->id], ['class' => 'btn bg-secondary text-white btn-sm']) ?>
                    <?php endif; ?>
                </div>

                <!-- PASO 3 -->
                <div class="col-md-3 <?= !$formato2 ? 'opacity-50' : '' ?>">
                    <h5 class="fw-bold">Paso 3: Requisición (FO-03)</h5>
                    <?php if (!$formato2): ?>
                        <p class="text-danger small">Bloqueado</p>
                    <?php elseif (!$formato3): ?>
                        <p class="text-primary small">Listo para requisición.</p>
                        <?= Html::a('Crear Requisición', ['requisicion-bienes/create', 'proveedor_id' => $model->id], ['class' => 'btn btn-primary btn-sm bg-tecnm border-0']) ?>
                    <?php else: ?>
                        <p class="text-success font-weight-bold mb-1">✓ Requisitado</p>
                        <?= Html::a('Ver FO-03', ['requisicion-bienes/view', 'id' => $formato3->id], ['class' => 'btn bg-secondary text-white btn-sm']) ?>
                    <?php endif; ?>
                </div>

                <!-- PASO 4 -->
                <div class="col-md-3 <?= !$formato3 ? 'opacity-50' : '' ?>">
                    <h5 class="fw-bold">Paso 4: Catálogo (FO-04)</h5>
                    <?php if (!$formato3): ?>
                        <p class="text-danger small">Bloqueado</p>
                    <?php else: ?>
                        <p class="text-success font-weight-bold mb-1">⭐ PROVEEDOR APROBADO</p>
                        <span class="badge bg-success px-3 py-2">Dado de Alta en Catálogo Maestro</span>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>
