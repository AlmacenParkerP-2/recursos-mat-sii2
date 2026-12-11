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

$formato1 = SeleccionProveedor::findOne(['proveedor_id' => $model->id]);
$formato2 = EvaluacionProveedor::findOne(['proveedor_id' => $model->id]);
$personasInduccion = InduccionTecnm::find()->where(['proveedor_id' => $model->id])->all();
$hoy = new \DateTime('today');
?>
<div class="proveedor-view">

    <div class="mt-3 mb-2">
        <?= Html::a('⬅ Regresar al Catálogo de Proveedores', ['index'], ['class' => 'btn btn-outline-secondary fw-bold']) ?>
    </div>

    <div class="card my-3 shadow-sm">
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

                <!-- PASO 3 (FINAL): Video Inducción por Persona -->
                <div class="col-md-4 mb-3 <?= !$formato2 ? 'opacity-50' : '' ?>">
                    <h5 class="fw-bold">Paso 3: Inducción TecNM</h5>
                    <?php if (!$formato2): ?>
                        <p class="text-danger small">Bloqueado (Requiere Paso 2)</p>
                        <button class="btn btn-primary bg-tecnm border-0 btn-sm" disabled>🎥 Iniciar Inducción</button>
                    <?php elseif (empty($personasInduccion)): ?>
                        <p class="text-primary small">Registrar personas que vieron el video.</p>
                        <?= Html::a('🎥 Iniciar Inducción', ['induccion-tecnm/create', 'proveedor_id' => $model->id], ['class' => 'btn btn-primary bg-tecnm border-0 btn-sm']) ?>
                    <?php else: ?>
                        <p class="text-success fw-bold mb-2 small">⭐ APROBADO EN CATÁLOGO (<?= count($personasInduccion) ?> persona(s))</p>
                        
                        <!-- LISTA INDIVIDUAL CON CONTADOR DE 1 AÑO POR PERSONA -->
                        <div class="text-start mb-2">
                            <?php foreach ($personasInduccion as $p): ?>
                                <?php
                                $visto = new \DateTime($p->fecha_registro);
                                $vence = (clone $visto)->modify('+1 year');
                                $dias = (int)$hoy->diff($vence)->format('%r%a');
                                ?>
                                <div class="bg-light border rounded p-2 mb-2 small">
                                    <div class="fw-bold text-dark">👤 <?= Html::encode($p->nombres_personas) ?></div>
                                    <div class="text-muted">Visto: <?= $visto->format('d/m/Y') ?> | Vence: <?= $vence->format('d/m/Y') ?></div>
                                    <div class="mt-1 d-flex justify-content-between align-items-center">
                                        <?php if ($dias > 15): ?>
                                            <span class="badge bg-success">Faltan <?= $dias ?> días</span>
                                        <?php elseif ($dias > 0): ?>
                                            <span class="badge bg-warning text-dark">⚠️ Faltan <?= $dias ?> días</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">❌ Vencido (<?= abs($dias) ?>d)</span>
                                        <?php endif; ?>

                                        <?php if ($dias <= 15): ?>
                                            <?= Html::a('🔄 Renovar', ['induccion-tecnm/create', 'proveedor_id' => $model->id, 'renovacion_id' => $p->id], ['class' => 'btn btn-warning btn-sm py-0 px-2 fw-bold']) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="d-flex justify-content-center gap-1">
                            <?= Html::a('Ver Evidencias', ['induccion-tecnm/view', 'id' => $personasInduccion[0]->id], ['class' => 'btn btn-success btn-sm']) ?>
                            <?= Html::a('➕ Agregar Persona', ['induccion-tecnm/create', 'proveedor_id' => $model->id], ['class' => 'btn btn-outline-primary btn-sm fw-bold']) ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>
