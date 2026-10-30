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

<div class="evaluacion-proveedor-form card shadow-sm p-4 border-0">
    <h3 class="text-dark border-bottom pb-2 mb-4 fw-bold">FORMATO: EVALUACIÓN DE DESEMPEÑO DE PROVEEDORES (SGI-ITM-AD-FO-02)</h3>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row bg-light p-3 rounded mb-4">
        <div class="col-md-6">
            <?= $form->field($model, 'proveedor_id')->textInput(['readonly' => true, 'class' => 'form-control bg-white fw-bold text-secondary'])->label('ID del Proveedor Asociado') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'fecha')->textInput(['type' => 'date', 'value' => date('Y-m-d'), 'class' => 'form-control fw-bold'])->label('Fecha de Evaluación') ?>
        </div>
    </div>

    <h5 class="text-warning mb-3 fw-bold">📋 Criterios de Evaluación Operativa y de Calidad</h5>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'calidad_producto')->dropDownList([
                25 => 'Excelente calidad / El producto o servicio cumple al 100% (25 pts)',
                15 => 'Calidad regular / Presentó detalles menores solucionables (15 pts)',
                0 => 'Mala calidad / Material defectuoso o servicio deficiente (0 pts)'
            ], ['class' => 'form-select sum-evaluacion', 'prompt' => '-- Selecciona una opción --'])->label('1. Calidad de los Bienes o Servicios') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'tiempo_entrega')->dropDownList([
                25 => 'Siempre a tiempo / Entregas puntuales en la fecha pactada (25 pts)',
                15 => 'Retrasos ocasionales / Justifica demoras de forma tolerable (15 pts)',
                0 => 'Frecuentes entregas tardías / Incumplimiento crítico de fechas (0 pts)'
            ], ['class' => 'form-select sum-evaluacion', 'prompt' => '-- Selecciona una opción --'])->label('2. Cumplimiento en Tiempos de Entrega') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'cumplimiento_cantidades')->dropDownList([
                25 => 'Surtido completo y exacto de acuerdo a lo solicitado (25 pts)',
                15 => 'Faltantes menores pero avisa con anticipación al Tec (15 pts)',
                0 => 'Surtido incompleto constantemente / Faltan insumos básicos (0 pts)'
            ], ['class' => 'form-select sum-evaluacion', 'prompt' => '-- Selecciona una opción --'])->label('3. Cumplimiento de Cantidades Solicitadas') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'servicio_postventa')->dropDownList([
                25 => 'Excelente atención, validación de garantías y soporte inmediato (25 pts)',
                15 => 'Atención regular o lenta a reclamos e incidencias menores (15 pts)',
                0 => 'No ofrece ningún tipo de soporte, atención ni garantías (0 pts)'
            ], ['class' => 'form-select sum-evaluacion', 'prompt' => '-- Selecciona una opción --'])->label('4. Servicio Postventa y Soporte Técnico') ?>
        </div>
    </div>

    <!-- BLOQUE AUTOMÁTICO DE RESULTADOS -->
    <div class="row mt-4 bg-light p-3 rounded align-items-center shadow-sm">
        <div class="col-md-4">
            <?= $form->field($model, 'total_puntos')->textInput(['readonly' => true, 'id' => 'eval-total', 'class' => 'form-control fw-bold text-center fs-4 text-warning bg-white'])->label('PUNTUACIÓN TOTAL (FO-02)') ?>
        </div>
        <div class="col-md-4 text-center">
            <label class="form-label fw-bold d-block text-secondary">DICTAMEN DEL DESEMPEÑO</label>
            <input type="text" id="eval-dictamen" class="form-control fw-bold text-center fs-4 bg-white border-0" readonly value="Calculando...">
        </div>
        <div class="col-md-4 text-end">
            <?= Html::submitButton('💾 Guardar Evaluación FO-02', ['class' => 'btn btn-warning btn-lg w-100 fw-bold py-3 text-white shadow-sm']) ?>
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
    
    if(total >= 70) {
        $('#eval-dictamen').val('DESEMPEÑO CONFORME ✔').css({'color': 'green', 'background-color': '#e8f5e9'});
    } else {
        $('#eval-dictamen').val('DESEMPEÑO CRÍTICO ❌').css({'color': 'red', 'background-color': '#ffebee'});
    }
}

$('.sum-evaluacion').on('change', function() {
    calcularEval();
});

calcularEval();
JS;
$this->registerJs($script);
?>
