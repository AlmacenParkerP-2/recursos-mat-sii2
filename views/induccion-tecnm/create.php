<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\InduccionTecnm $model */

$this->title = 'Paso 3: Video de Introducción al TecNM';
$this->params['breadcrumbs'][] = ['label' => 'Proveedores', 'url' => ['proveedor/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="induccion-tecnm-create my-4">
    <div class="card shadow-sm border-0 p-4">
        <h3 class="text-dark border-bottom pb-2 mb-3 fw-bold">🎥 PASO 3 (FINAL): INDUCCIÓN E INTRODUCCIÓN AL TECNM</h3>
        <p class="text-muted">Visualiza completo el video institucional y adjunta las evidencias solicitadas para finalizar el alta en el catálogo.</p>

        <!-- REPRODUCTOR DE VIDEO INSTITUCIONAL TECNM -->
        <div class="ratio ratio-16x9 mb-2 shadow-sm rounded overflow-hidden" style="max-height: 440px;">
            <iframe 
                src="https://youtube-nocookie.com" 
                title="TecNM - Video Institucional" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                referrerpolicy="strict-origin-when-cross-origin" 
                allowfullscreen>
            </iframe>
        </div>

        <!-- Enlace de respaldo por si el dueño del canal bloquea la reproducción incrustada -->
        <div class="text-end mb-4">
            <a href="https://www.youtube.com/watch?v=5TB0lmEPOYU" target="_blank" class="btn btn-outline-danger btn-sm">
                ▶ Si el reproductor no carga, haz clic aquí para ver el video en YouTube
            </a>
        </div>

        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

        <?= $form->field($model, 'proveedor_id')->hiddenInput()->label(false) ?>

        <div class="row">
            <div class="col-md-12 mb-3">
                <?= $form->field($model, 'nombres_personas')->textarea([
                    'rows' => 3,
                    'placeholder' => 'Escribe los nombres completos de las personas de la empresa que vieron el video (separados por coma o renglón)...'
                ])->label('1. Nombres completos de las personas que vieron el video') ?>
            </div>
        </div>

        <div class="row bg-light p-3 rounded mb-4">
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'archivo_video')->fileInput(['class' => 'form-control', 'accept' => 'image/*'])->label('2. Subir imagen de evidencia viendo el video (JPG/PNG)') ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'archivo_identificacion')->fileInput(['class' => 'form-control', 'accept' => 'image/*'])->label('3. Subir imagen de Identificación Oficial (JPG/PNG)') ?>
            </div>
        </div>

        <div class="text-end">
            <?= Html::submitButton('⭐ Guardar Evidencias y Finalizar Alta', ['class' => 'btn btn-success bg-tecnm border-0 btn-lg px-4 fw-bold']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
