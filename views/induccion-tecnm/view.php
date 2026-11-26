<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\InduccionTecnm $model */

$this->title = 'Evidencia de Inducción TecNM';
$this->params['breadcrumbs'][] = ['label' => 'Ficha del Proveedor', 'url' => ['proveedor/view', 'id' => $model->proveedor_id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="induccion-tecnm-view my-4">
    <div class="card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
            <h3 class="fw-bold m-0">Evidencia de Inducción al TecNM</h3>
            <?= Html::a('⬅ Volver a la Ficha del Proveedor', ['proveedor/view', 'id' => $model->proveedor_id], ['class' => 'btn btn-secondary']) ?>
        </div>

        <div class="mb-4">
            <h5 class="fw-bold text-primary">Personas que tomaron la inducción:</h5>
            <p class="bg-light p-3 rounded border"><?= nl2br(Html::encode($model->nombres_personas)) ?></p>
        </div>

        <div class="row text-center">
            <div class="col-md-6 mb-3">
                <h5 class="fw-bold mb-2">Evidencia viendo el video</h5>
                <img src="<?= Url::to('@web/' . $model->evidencia_video) ?>" class="img-fluid rounded shadow-sm border" style="max-height: 350px;">
            </div>
            <div class="col-md-6 mb-3">
                <h5 class="fw-bold mb-2">Identificación Oficial</h5>
                <img src="<?= Url::to('@web/' . $model->evidencia_identificacion) ?>" class="img-fluid rounded shadow-sm border" style="max-height: 350px;">
            </div>
        </div>
    </div>
</div>
