<?php

use app\models\Proveedor;
use app\models\SeleccionProveedor;
use app\models\EvaluacionProveedor;
use app\models\InduccionTecnm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ProveedorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Catálogo de Proveedores';
$this->params['breadcrumbs'][] = $this->title;

// Revisar vigencia individual de cada persona registrada
$alertasRenovacion = [];
$todasInducciones = InduccionTecnm::find()->all();
$hoy = new \DateTime('today');

foreach ($todasInducciones as $ind) {
    if (!empty($ind->fecha_registro) && $ind->proveedor) {
        $fechaVisto = new \DateTime($ind->fecha_registro);
        $fechaVencimiento = (clone $fechaVisto)->modify('+1 year');
        $dias = (int)$hoy->diff($fechaVencimiento)->format('%r%a');
        
        if ($dias <= 15) {
            $alertasRenovacion[] = [
                'id_registro' => $ind->id,
                'persona' => $ind->nombres_personas,
                'proveedor' => $ind->proveedor,
                'dias' => $dias,
                'fecha_vence' => $fechaVencimiento->format('d/m/Y')
            ];
        }
    }
}
?>
<div class="proveedor-index">

    <!-- NOTIFICACIÓN DE 15 DÍAS POR PERSONA -->
    <?php if (!empty($alertasRenovacion)): ?>
        <div class="alert alert-warning border-warning shadow-sm mt-4" role="alert">
            <h5 class="alert-heading fw-bold mb-2">🔔 Aviso de Renovación Anual de Video de Inducción (TecNM)</h5>
            <p class="mb-2 small">Las siguientes personas están a <strong>15 días o menos</strong> de cumplir un año desde que vieron el video y deben volver a verlo:</p>
            <ul class="mb-0">
                <?php foreach ($alertasRenovacion as $alerta): ?>
                    <li class="mb-1">
                        <strong><?= Html::encode($alerta['persona']) ?></strong> (Empresa: <em><?= Html::encode($alerta['proveedor']->nombre_empresa) ?></em>) — 
                        <?php if ($alerta['dias'] > 0): ?>
                            <span class="text-danger fw-bold">Faltan <?= $alerta['dias'] ?> días</span> (Vence el <?= $alerta['fecha_vence'] ?>)
                        <?php else: ?>
                            <span class="badge bg-danger">Vencido desde el <?= $alerta['fecha_vence'] ?></span>
                        <?php endif; ?>
                        <?= Html::a('🎥 Renovar Persona', ['induccion-tecnm/create', 'proveedor_id' => $alerta['proveedor']->id, 'renovacion_id' => $alerta['id_registro']], ['class' => 'btn btn-dark btn-sm ms-2 py-0']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center my-4">
        <h2 class="text-dark fw-bold m-0"><?= Html::encode($this->title) ?></h2>
        
        <div class="d-flex flex-column gap-2">
            <?= Html::a('📄 Descargar Catálogo (FO-04 PDF)', ['catalogo-pdf'], [
                'class' => 'btn btn-dark shadow-sm fw-bold',
                'target' => '_blank',
            ]) ?>
            <?= Html::a('➕ Registrar Nuevo Proveedor', ['create'], [
                'class' => 'btn btn-success bg-tecnm border-0 shadow-sm fw-bold'
            ]) ?>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light text-dark fw-bold">
            📋 Registros Activos en el Sistema
        </div>
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover table-striped table-bordered m-0 align-middle'],
                'layout' => "{items}\n<div class='p-3 border-top d-flex justify-content-between text-muted small'>{summary}{pager}</div>",
                'columns' => [
                    [
                        'attribute' => 'id',
                        'headerOptions' => ['style' => 'width: 60px;', 'class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center fw-bold'],
                    ],
                    [
                        'attribute' => 'nombre_empresa',
                        'label' => 'Nombre / Razón Social',
                    ],
                    [
                        'attribute' => 'actividad_comercial',
                        'label' => 'Actividad Comercial',
                    ],
                    [
                        'attribute' => 'telefono',
                        'label' => 'Teléfono',
                        'headerOptions' => ['style' => 'width: 130px;'],
                    ],
                    [
                        'attribute' => 'estatus',
                        'label' => 'Estatus y Vigencia',
                        'format' => 'raw',
                        'headerOptions' => ['style' => 'width: 260px;', 'class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center'],
                        'value' => function ($model) {
                            $estatusRaw = !empty($model->estatus) ? $model->estatus : 'Pendiente';
                            
                            $f1 = SeleccionProveedor::findOne(['proveedor_id' => $model->id]);
                            $f2 = EvaluacionProveedor::findOne(['proveedor_id' => $model->id]);
                            $personas = InduccionTecnm::find()->where(['proveedor_id' => $model->id])->all();
                            
                            $puntos = '';
                            if ($f2) {
                                $puntos = ' | ' . $f2->total_puntos . ' pts';
                            } elseif ($f1) {
                                $puntos = ' | ' . $f1->total_puntos . ' pts';
                            }

                            if (strpos($estatusRaw, 'Rechazado') !== false) {
                                return '<span class="badge bg-danger fs-6 px-3 py-2 shadow-sm">Rechazado' . $puntos . '</span>';
                            }

                            if (!empty($personas) || $estatusRaw === 'Aprobado en Catálogo') {
                                $hoy = new \DateTime('today');
                                $menorDias = null;

                                foreach ($personas as $p) {
                                    if (!empty($p->fecha_registro)) {
                                        $vence = (new \DateTime($p->fecha_registro))->modify('+1 year');
                                        $d = (int)$hoy->diff($vence)->format('%r%a');
                                        if ($menorDias === null || $d < $menorDias) {
                                            $menorDias = $d;
                                        }
                                    }
                                }

                                if ($menorDias !== null && $menorDias <= 0) {
                                    return '<span class="badge bg-danger fs-6 px-3 py-2 shadow-sm">⚠️ Inducción Vencida' . $puntos . '</span>';
                                } elseif ($menorDias !== null && $menorDias <= 15) {
                                    return '<span class="badge bg-warning text-dark fs-6 px-3 py-2 shadow-sm">⏳ Renovar en ' . $menorDias . 'd' . $puntos . '</span>';
                                }

                                $infoPersonas = !empty($personas) ? '<div class="small text-muted mt-1">👥 ' . count($personas) . ' persona(s) vigente(s)</div>' : '';
                                return '<span class="badge bg-success fs-6 px-3 py-2 shadow-sm">Aprobado' . $puntos . '</span>' . $infoPersonas;
                            }

                            if ($f2 || $f1 || strpos($estatusRaw, 'Evaluado') !== false || strpos($estatusRaw, 'Aprobado F1') !== false) {
                                return '<span class="badge bg-warning text-dark fs-6 px-3 py-2 shadow-sm">🎥 Pendiente Video' . $puntos . '</span>';
                            }

                            return '<span class="badge bg-info text-dark fs-6 px-3 py-2 shadow-sm">Pendiente</span>';
                        },
                    ],
                    [
                        'class' => ActionColumn::className(),
                        'header' => 'Acciones',
                        'template' => '{view}',
                        'headerOptions' => ['style' => 'width: 80px;', 'class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center'],
                        'urlCreator' => function ($action, Proveedor $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        }
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
