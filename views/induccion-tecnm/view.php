<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\InduccionTecnm[] $personas */
/** @var int $proveedor_id */

$this->title = 'Evidencias de Inducción por Persona';
$this->params['breadcrumbs'][] = ['label' => 'Ficha del Proveedor', 'url' => ['proveedor/view', 'id' => $proveedor_id]];
$this->params['breadcrumbs'][] = $this->title;
$hoy = new \DateTime('today');
?>

<div class="induccion-tecnm-view my-4">
    <div class="card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <h3 class="fw-bold m-0">👥 Evidencias de Inducción al TecNM</h3>
            <div class="d-flex gap-2">
                <?= Html::a('➕ Agregar Persona', ['create', 'proveedor_id' => $proveedor_id], ['class' => 'btn btn-primary fw-bold']) ?>
                <?= Html::a('⬅ Volver a la Ficha', ['proveedor/view', 'id' => $proveedor_id], ['class' => 'btn btn-secondary fw-bold']) ?>
            </div>
        </div>

        <?php foreach ($personas as $idx => $p): ?>
            <?php
            $visto = new \DateTime($p->fecha_registro);
            $vence = (clone $visto)->modify('+1 year');
            $dias = (int)$hoy->diff($vence)->format('%r%a');
            ?>
            <div class="card border mb-4 shadow-sm">
                <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <span class="badge bg-dark me-2">#<?= $idx + 1 ?></span>
                        <strong class="fs-5 text-dark"><?= Html::encode($p->nombres_personas) ?></strong>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="small text-muted">📅 Visto: <strong><?= $visto->format('d/m/Y') ?></strong> | Vence: <strong><?= $vence->format('d/m/Y') ?></strong></span>
                        <?php if ($dias > 15): ?>
                            <span class="badge bg-success py-2 px-3">Faltan <?= $dias ?> días</span>
                        <?php elseif ($dias > 0): ?>
                            <span class="badge bg-warning text-dark py-2 px-3">⚠️ Faltan <?= $dias ?> días</span>
                        <?php else: ?>
                            <span class="badge bg-danger py-2 px-3">❌ Vencido (Hace <?= abs($dias) ?> días)</span>
                        <?php endif; ?>

                        <?= Html::a('🔄 Renovar Video', ['create', 'proveedor_id' => $proveedor_id, 'renovacion_id' => $p->id], ['class' => 'btn btn-warning btn-sm fw-bold']) ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-6 mb-2">
                            <p class="fw-bold text-secondary mb-1">Evidencia viendo el video</p>
                            <img src="<?= Url::to('@web/' . $p->evidencia_video) ?>" class="img-fluid rounded shadow-sm border" style="max-height: 280px;">
                        </div>
                        <div class="col-md-6 mb-2">
                            <p class="fw-bold text-secondary mb-1">Identificación Oficial / Credencial</p>
                            <img src="<?= Url::to('@web/' . $p->evidencia_identificacion) ?>" class="img-fluid rounded shadow-sm border" style="max-height: 280px;">
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
