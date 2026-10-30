<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\EvaluacionProveedor $model */
/** @var yii\widgets\ActiveForm $form */

if (isset($_GET['proveedor_id'])) {
    $model->proveedor_id = $_GET['proveedor_id'];
}
?>

<div class="evaluacion-proveedor-form card shadow-sm p-4">
    <h4 class="text-dark border-bottom pb-2 mb-3">FORMATO: EVALUACIÓN DE DESEMPEÑO DE PROVEEDORES (SGI-ITM-AD-FO-02)</h4>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'proveedor_id')->textInput(['readonly' => true])->label('ID del Proveedor a Evaluar') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'fecha')->textInput(['type' => 'date', 'value' => date('Y-m-d')])->label('Fecha de Evaluación') ?>
        </div>
    </div>

    <h5 class="text-secondary mt-3">Criterios de Evaluación Operativa y de Calidad</h5>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'calidad_producto')->dropDownList([
                25 => 'Excelente calidad / Sin defectos (25 pts)',
                15 => 'Calidad regular / Pocos detalles (15 pts)',
                0 => 'Mala calidad / Defectuoso (0 pts)'
            ], ['class' => 'form-select sum-evaluacion'])->label('1. Calidad de los Bienes o Servicios') ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'tiempo_entrega')->dropDownList([
                25 => 'Siempre a tiempo / Puntual (25 pts)',
                15 => 'Retrasos ocasionales tolerables (15 pts)',
                0 => 'Frecuentes entregas tardías (0 pts)'
            ], ['class' => 'form-select sum-evaluacion'])->label('2. Cumplimiento en Tiempos de Entrega') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'cumplimiento_cantidades')->dropDownList([
                25 => 'Surtido completo según lo pedido (25 pts)',
                15 => 'Faltantes menores con aviso (15 pts)',
                0 => 'Surtido incompleto constantemente (0 pts)'
            ], ['class' => 'form-select sum-evaluacion'])->label('3. Cumplimiento de Cantidades Solicitadas') ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'servicio_postventa')->dropDownList([
                25 => 'Excelente atención, garantías e incidencias (25 pts)',
                15 => 'Atención regular a reclamos (15 pts)',
                0 => 'No ofrece soporte ni garantías (0 pts)'
            ], ['class' => 'form-select sum-evaluacion'])->label('4. Servicio Postventa y Soporte Técnico') ?>
        </div>
    </div>

    <div class="row mt-4 bg-light p-3 rounded align-items-center">
        <div class="col-md-4">
            <?= $form->field($model, 'total_puntos')->textInput(['readonly' => true, 'id' => 'eval-total', 'class' => 'form-control fw-bold text-center fs-4 text-warning'])->label('PUNTUACIÓN TOTAL (FO-02)') ?>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold">Dictamen del Desempeño</label>
            <input type="text" id="eval-dictamen" class="form-control fw-bold text-center fs-4 bg-white" readonly value="Pendiente">
        </div>
        <div class="col-md-4 text-end">
            <?= Html::submitButton('Guardar Evaluación Continua', ['class' => 'btn btn-warning btn-lg w-100 text-white']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$script = <<< JS
function calcularEval() {
    let total = 0;
    $('.sum-evaluacion').each(function() {
        total += parseInt($(this).val()) || 0;
    });
    
    $('#eval-total').val(total);
    
    // Para el FO-02 supongamos una aprobación mínima de 70 puntos
    if(total >= 70) {
        $('#eval-dictamen').val('DESEMPEÑO CONFORME').css('color', 'green');
    } else {
        $('#eval-dictamen').val('DESEMPEÑO CRÍTICO').css('color', 'red');
    }
}

$('.sum-evaluacion').on('change', function() {
    calcularEval();
});

calcularEval();
JS;
$this->registerJs($script);
?>
