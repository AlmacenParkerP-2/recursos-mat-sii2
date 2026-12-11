<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var int $proveedor_id */
/** @var app\models\InduccionTecnm|null $renovacion */

$this->title = $renovacion ? 'Renovar Inducción Individual' : 'Paso 3: Video de Introducción al TecNM';
$this->params['breadcrumbs'][] = ['label' => 'Proveedores', 'url' => ['proveedor/index']];
$this->params['breadcrumbs'][] = ['label' => 'Ficha del Proveedor', 'url' => ['proveedor/view', 'id' => $proveedor_id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="induccion-tecnm-create my-4">
    <div class="card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
            <h3 class="text-dark fw-bold m-0">
                🎥 <?= $renovacion ? 'RENOVACIÓN ANUAL DE INDUCCIÓN TECNM' : 'PASO 3 (FINAL): INDUCCIÓN AL TECNM POR PERSONA' ?>
            </h3>
            <?= Html::a('⬅ Regresar', ['proveedor/view', 'id' => $proveedor_id], ['class' => 'btn btn-outline-secondary btn-sm fw-bold']) ?>
        </div>

        <p class="text-muted">Visualiza el video institucional y registra individualmente a cada persona que lo vio junto con sus evidencias.</p>

        <!-- REPRODUCTOR DE VIDEO -->
        <div class="mb-4 shadow-sm rounded overflow-hidden bg-dark text-center">
            <video width="100%" style="max-height: 400px;" controls>
                <source src="<?= Url::to('@web/uploads/induccion.mp4') ?>" type="video/mp4">
                Tu navegador no soporta la reproducción de video.
            </video>
        </div>

        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-primary m-0">👥 Personas que vieron el video</h5>
            <?php if (!$renovacion): ?>
                <button type="button" id="btn-agregar-persona" class="btn btn-primary fw-bold shadow-sm">
                    ➕ Agregar otra persona
                </button>
            <?php endif; ?>
        </div>

        <!-- CONTENEDOR DINÁMICO DE PERSONAS -->
        <div id="contenedor-personas">
            <div class="persona-item card bg-light border p-3 mb-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark fs-6 titulo-persona">Persona #1</span>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Nombre completo de la persona</label>
                        <input type="text" name="Personas[0][nombre]" class="form-control" required
                               value="<?= $renovacion ? Html::encode($renovacion->nombres_personas) : '' ?>"
                               placeholder="Ej. Juan Pérez López">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-bold">Imagen de evidencia viendo el video (JPG/PNG)</label>
                        <input type="file" name="Personas[0][archivo_video]" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-bold">Imagen de Identificación Oficial / Credencial (JPG/PNG)</label>
                        <input type="file" name="Personas[0][archivo_identificacion]" class="form-control" accept="image/*" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-end mt-4">
            <?= Html::submitButton('⭐ Guardar Evidencias y Finalizar', ['class' => 'btn btn-success bg-tecnm border-0 btn-lg px-5 fw-bold shadow']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php
$script = <<< JS
let contador = 1;

$('#btn-agregar-persona').on('click', function() {
    let numeroVisible = $('.persona-item').length + 1;
    let html = `
        <div class="persona-item card bg-light border p-3 mb-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-dark fs-6 titulo-persona">Persona #\${numeroVisible}</span>
                <button type="button" class="btn btn-danger btn-sm btn-eliminar-persona">✖ Quitar</button>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">Nombre completo de la persona</label>
                    <input type="text" name="Personas[\${contador}][nombre]" class="form-control" required placeholder="Ej. María García Hernández">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">Imagen de evidencia viendo el video (JPG/PNG)</label>
                    <input type="file" name="Personas[\${contador}][archivo_video]" class="form-control" accept="image/*" required>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">Imagen de Identificación Oficial / Credencial (JPG/PNG)</label>
                    <input type="file" name="Personas[\${contador}][archivo_identificacion]" class="form-control" accept="image/*" required>
                </div>
            </div>
        </div>
    `;
    $('#contenedor-personas').append(html);
    contador++;
});

$(document).on('click', '.btn-eliminar-persona', function() {
    $(this).closest('.persona-item').remove();
    $('.persona-item').each(function(idx) {
        $(this).find('.titulo-persona').text('Persona #' + (idx + 1));
    });
});
JS;
$this->registerJs($script);
?>
