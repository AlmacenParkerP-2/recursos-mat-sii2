<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\SeleccionProveedor $model */
/** @var yii\widgets\ActiveForm $form */

// Captura el ID del proveedor desde la barra de direcciones de forma automática
if (isset($_GET['proveedor_id'])) {
    $model->proveedor_id = $_GET['proveedor_id'];
}
?>

<div class="seleccion-proveedor-form card shadow-sm p-4 border-0">
    <h3 class="text-dark border-bottom pb-2 mb-4 fw-bold">FORMATO: SELECCIÓN DE PROVEEDORES (SGI-ITM-AD-FO-01)</h3>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row bg-light p-3 rounded mb-4">
        <div class="col-md-6">
            <?= $form->field($model, 'proveedor_id')->textInput(['readonly' => true, 'class' => 'form-control bg-white fw-bold text-secondary'])->label('ID del Proveedor Asociado') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'fecha')->textInput(['type' => 'date', 'value' => date('Y-m-d'), 'class' => 'form-control fw-bold'])->label('Fecha de Evaluación') ?>
        </div>
    </div>

    <h5 class="text-primary mb-3 fw-bold">📋 Criterios de Selección Comercial (Selecciona una opción por renglón)</h5>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'criterio_1')->dropDownList([
                20 => 'Cumple cabalmente con Constancia de Situación Fiscal (20 pts)',
                0 => 'No cumple / Documentación incompleta (0 pts)'
            ], ['class' => 'form-select sum-criterio', 'prompt' => '-- Selecciona una opción --'])->label('1. Requisitos Fiscales e Infraestructura') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'criterio_2')->dropDownList([
                20 => 'Excelente porcentaje de descuento superior al 15% (20 pts)',
                15 => 'Buen descuento comercial entre 10% y 15% (15 pts)',
                10 => 'Descuento regular o limitado menor al 10% (10 pts)',
                5 => 'Ofrece muy poco o nulo beneficio de descuento (5 pts)'
            ], ['class' => 'form-select sum-criterio', 'prompt' => '-- Selecciona una opción --'])->label('2. Descuentos Ofrecidos') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'criterio_3')->dropDownList([
                16 => 'Línea de crédito amplia mayor a 30 días (16 pts)',
                12 => 'Crédito estándar entre 15 y 30 días (12 pts)',
                8 => 'Poco crédito menor a 15 días autorizado (8 pts)',
                0 => 'Requiere pago de contado de manera estricta (0 pts)'
            ], ['class' => 'form-select sum-criterio', 'prompt' => '-- Selecciona una opción --'])->label('3. Condiciones de Crédito') ?>
        </div>

        <div class="col-md-6 mb-3">
            <?= $form->field($model, 'criterio_4')->dropDownList([
                16 => 'Horario flexible / Entrega en turnos especiales (16 pts)',
                12 => 'Horario comercial estándar de oficina (12 pts)',
                8 => 'Horario muy limitado o restringido (8 pts)'
            ], ['class' => 'form-select sum-criterio', 'prompt' => '-- Selecciona una opción --'])->label('4. Horario de Servicio') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'criterio_5')->dropDownList([
                10 => 'Respuesta inmediata y efectiva por correo/teléfono (10 pts)',
                7 => 'Atención regular con tiempos de espera aceptables (7 pts)',
                5 => 'Comunicación lenta o difícil de contactar (5 pts)'
            ], ['class' => 'form-select sum-criterio', 'prompt' => '-- Selecciona una opción --'])->label('5. Rapidez de Comunicación') ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'criterio_6')->dropDownList([
                10 => 'Flete incluido a las instalaciones del Tec sin costo (10 pts)',
                0 => 'Tiene costo extra por envío / No cuenta con reparto (0 pts)'
            ], ['class' => 'form-select sum-criterio', 'prompt' => '-- Selecciona una opción --'])->label('6. Entrega a Domicilio') ?>
        </div>

        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'criterio_7')->dropDownList([
                8 => 'Alto interés manifestado en ser proveedor del Tec (8 pts)',
                0 => 'Bajo o nulo interés en participar en el catálogo (0 pts)'
            ], ['class' => 'form-select sum-criterio', 'prompt' => '-- Selecciona una opción --'])->label('7. Interés en ser Proveedor') ?>
        </div>
    </div>

    <!-- BLOQUE AUTOMÁTICO DE RESULTADOS -->
    <div class="row mt-4 bg-light p-3 rounded align-items-center shadow-sm">
        <div class="col-md-4">
            <?= $form->field($model, 'total_puntos')->textInput(['readonly' => true, 'id' => 'txt-total', 'class' => 'form-control fw-bold text-center fs-4 text-primary bg-white'])->label('PUNTUACIÓN TOTAL') ?>
        </div>
        <div class="col-md-4 text-center">
            <label class="form-label fw-bold d-block text-secondary">DICTAMEN INSTITUCIONAL</label>
            <input type="text" id="txt-dictamen" class="form-control fw-bold text-center fs-4 bg-white border-0" readonly value="Calculando...">
        </div>
        <div class="col-md-4 text-end">
            <?= Html::submitButton('💾 Guardar Evaluación FO-01', ['class' => 'btn btn-success btn-lg w-100 fw-bold py-3 shadow-sm']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
// Script de JavaScript para calcular puntajes en tiempo real sin recargar la página
$script = <<< JS
function calcularTotal() {
    let total = 0;
    $('.sum-criterio').each(function() {
        total += parseInt($(this).val()) || 0;
    });
    
    $('#txt-total').val(total);
    
    // Mínimo de 70 puntos para ser aprobado por Recursos Materiales
    if(total >= 70) {
        $('#txt-dictamen').val('APROBADO ✔').css({'color': 'green', 'background-color': '#e8f5e9'});
    } else {
        $('#txt-dictamen').val('RECHAZADO ❌').css({'color': 'red', 'background-color': '#ffebee'});
    }
}

// Escuchar cambios en los menús desplegables
$('.sum-criterio').on('change', function() {
    calcularTotal();
});

calcularTotal();
JS;
$this->registerJs($script);
?>
