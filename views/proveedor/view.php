<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use app\models\SeleccionProveedor;
use app\models\EvaluacionProveedor;
use app\models\InduccionTecnm;

/** @var yii\web\View $this */
/** @var app\models\Proveedor $model */

$this->title = $model->nombre_empresa;
$this->params['breadcrumbs'][] = ['label' => 'Proveedores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

// Consultar registros de las 3 etapas
$formato1 = SeleccionProveedor::findOne(['proveedor_id' => $model->id]);
$formato2 = EvaluacionProveedor::findOne(['proveedor_id' => $model->id]);
$induccion = InduccionTecnm::findOne(['proveedor_id' => $model->id]);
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
                    'actividad_comercial',
                    [
                        'attribute' => 'estatus',
                        'format' => 'raw',
                        'value' => function($model) {
                            $badge = (strpos($model->estatus, 'Aprobado') !== false) ? 'bg-success' : 'bg-info text-dark';
                            return '<span class="badge ' . $badge . ' fs-6">' . $model->estatus . '</span>';
                        }
                    ],
                ],
            ]) ?>
        </div>
    </div>

    <!-- MAPA SECUENCIAL DE 3 PASOS -->
    <div class="card my-4 shadow-sm border-warning">
        <div class="card-header bg-light text-dark font-weight-bold">
            📋 Flujo del Sistema de Gestión de Calidad (3 Pasos Obligatorios)
        </div>
        <div class="card-body">
            <div class="row text-center">
                
                <!-- PASO 1: Selección (FO-01) -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Paso 1: Selección (FO-01)</h5>
                    <?php if (!$formato1): ?>
                        <p class="text-muted small">Evaluación comercial inicial.</p>
                        <?= Html::a('Evaluar Registro', ['seleccion-proveedor/create', 'proveedor_id' => $model->id], ['class' => 'btn btn-primary btn-sm']) ?>
                    <?php else: ?>
                        <p class="text-success fw-bold mb-1 small">✓ Completado (<?= $formato1->total_puntos ?> pts)</p>
                        <?= Html::a('Ver FO-01', ['seleccion-proveedor/view', 'id' => $formato1->id], ['class' => 'btn bg-secondary text-white btn-sm']) ?>
                    <?php endif; ?>
                </div>

                <!-- PASO 2: Evaluación (FO-02) -->
                <div class="col-md-4 mb-3 <?= !$formato1 ? 'opacity-50' : '' ?>">
                    <h5 class="fw-bold">Paso 2: Evaluación (FO-02)</h5>
                    <?php if (!$formato1): ?>
                        <p class="text-danger small">Bloqueado (Requiere Paso 1)</p>
                        <button class="btn btn-warning btn-sm text-white" disabled>Iniciar FO-02</button>
                    <?php elseif (!$formato2): ?>
                        <p class="text-warning small">Listo para evaluar desempeño.</p>
                        <?= Html::a('Evaluar Desempeño', ['evaluacion-proveedor/create', 'proveedor_id' => $model->id], ['class' => 'btn btn-warning btn-sm text-white']) ?>
                    <?php else: ?>
                        <p class="text-success fw-bold mb-1 small">✓ Completado (<?= $formato2->total_puntos ?> pts)</p>
                        <?= Html::a('Ver FO-02', ['evaluacion-proveedor/view', 'id' => $formato2->id], ['class' => 'btn bg-secondary text-white btn-sm']) ?>
                    <?php endif; ?>
                </div>

                <!-- PASO 3 (FINAL): Video Inducción TecNM -->
                <div class="col-md-4 mb-3 <?= !$formato2 ? 'opacity-50' : '' ?>">
                    <h5 class="fw-bold">Paso 3: Inducción TecNM</h5>
                    <?php if (!$formato2): ?>
                        <p class="text-danger small">Bloqueado (Requiere Paso 2)</p>
                        <button class="btn btn-primary bg-tecnm border-0 btn-sm" disabled>🎥 Iniciar Inducción</button>
                    <?php elseif (!$induccion): ?>
                        <p class="text-primary small">Ver video y subir evidencias para finalizar.</p>
                        <?= Html::a('🎥 Iniciar Inducción', ['induccion-tecnm/create', 'proveedor_id' => $model->id], ['class' => 'btn btn-primary bg-tecnm border-0 btn-sm']) ?>
                    <?php else: ?>
                        <p class="text-success fw-bold mb-1 small">⭐ APROBADO EN CATÁLOGO (FO-04)</p>
                        <?= Html::a('Ver Evidencias', ['induccion-tecnm/view', 'id' => $induccion->id], ['class' => 'btn btn-success btn-sm']) ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>
