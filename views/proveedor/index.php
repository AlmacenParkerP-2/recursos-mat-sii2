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
?>
<div class="proveedor-index">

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
                        'label' => 'Estatus y Calificación',
                        'format' => 'raw',
                        'headerOptions' => ['style' => 'width: 240px;', 'class' => 'text-center'],
                        'contentOptions' => ['class' => 'text-center'],
                        'value' => function ($model) {
                            $estatusRaw = !empty($model->estatus) ? $model->estatus : 'Pendiente';
                            
                            // Consultar el avance en las 3 etapas
                            $f1 = SeleccionProveedor::findOne(['proveedor_id' => $model->id]);
                            $f2 = EvaluacionProveedor::findOne(['proveedor_id' => $model->id]);
                            $induccion = InduccionTecnm::findOne(['proveedor_id' => $model->id]);
                            
                            $puntos = '';
                            if ($f2) {
                                $puntos = ' | Calif: ' . $f2->total_puntos . ' pts';
                            } elseif ($f1) {
                                $puntos = ' | Calif: ' . $f1->total_puntos . ' pts';
                            }

                            // 1. Si fue rechazado en alguna evaluación
                            if (strpos($estatusRaw, 'Rechazado') !== false) {
                                return '<span class="badge bg-danger fs-6 px-3 py-2 shadow-sm">Rechazado' . $puntos . '</span>';
                            }

                            // 2. Si ya terminó las 3 etapas (incluyendo el video de inducción)
                            if ($induccion || $estatusRaw === 'Aprobado en Catálogo') {
                                return '<span class="badge bg-success fs-6 px-3 py-2 shadow-sm">Aprobado' . $puntos . '</span>';
                            }

                            // 3. Si ya tiene las evaluaciones FO-01/FO-02 pero aún NO sube la evidencia del video
                            if ($f2 || $f1 || strpos($estatusRaw, 'Evaluado') !== false || strpos($estatusRaw, 'Aprobado F1') !== false) {
                                return '<span class="badge bg-warning text-dark fs-6 px-3 py-2 shadow-sm">🎥 Pendiente Video' . $puntos . '</span>';
                            }

                            // 4. Si es recién registrado y no ha iniciado ningún paso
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
