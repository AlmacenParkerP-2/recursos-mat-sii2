<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\SeleccionProveedor $model */
/** @var yii\widgets\ActiveForm $form */

// Si venimos desde la ficha del proveedor, capturar su ID automáticamente
if (isset($_GET['proveedor_id'])) {
    $model->proveedor_id = $_GET['proveedor_id'];
}
?>

<div class="seleccion-proveedor-form card shadow-sm p-4">
    <h4 class="text-dark border-bottom pb-2 mb-3">FORMATO: SELECCIÓN DE PROVEEDORES (SGI-ITM-AD-FO-01)</h4>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'proveedor_id')->textInput(['readonly' => true])->label('ID del Proveedor a Evaluar') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'fecha')->textInput(['type' => 'date', 'value' => date('Y-m-m')])->label('Fecha de Evaluación') ?>
        </div>
    </div>

    <h5 class="text-secondary mt-3">Criterios de Evaluación Comercial</h5>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'criterio_1')->dropDownList([
                20 => 'Cumple cabalmente (20 pts)',
                0 => 'No cumple / Incompleto (0 pts)'
            ], ['class' => 'form-select sum-criterio'])->label('1. Requisitos Fiscales e Infraestructura') ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'criterio_2')->dropDownList([
                20 => 'Excelente descuento (20 pts)',
                15 => 'Buen descuento (15 pts)',
                10 => 'Descuento regular (10 pts)',
                5 => 'Poco descuento (5 pts)'
            ], ['class' => 'form-select sum-criterio'])->label('2. Descuentos Ofrecidos') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'criterio_3')->dropDownList([
                16 => 'Crédito amplio (16 pts)',
                12 => 'Crédito regular (12 pts)',
                8 => 'Poco crédito (8 pts)',
                0 => 'Contado estricto (0 pts)'
            ], ['class' => 'form-select sum-criterio'])->label('3. Condiciones de Crédito') ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'criterio_4')->dropDownList([
                16 => 'Horario flexible / Ininterrumpido (16 pts)',
                12 => 'Horario comercial estándar (12 pts)',
                8 => 'Horario limitado (8 pts)'
            ], ['class' => 'form-select sum-criterio'])->label('4. Horario de Servicio') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'criterio_5')->dropDownList([
                10 => 'Inmediata y efectiva (10 pts)',
                7 => 'Regular (7 pts)',
                5 => 'Lenta (5 pts)'
            ], ['class' => 'form-select sum-criterio'])->label('5. Rapidez de Comunicación') ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'criterio_6')->dropDownList([
                10 => 'Incluido sin costo (10 pts)',
                0 => 'Tiene costo extra / No entrega (0 pts)'
            ], ['class' => 'form-select sum-criterio'])->label('6. Entrega a Domicilio') ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'criterio_7')->dropDownList([
                8 => 'Alto interés manifestado (8 pts)',
                0 => 'Bajo o nulo interés (0 pts)'
            ], ['class' => 'form-select sum-criterio'])->label('7. Interés en ser Proveedor') ?>
        </div>
    </div>

    <div class="row mt-4 bg-light p-3 rounded align-items-center">
        <div class="col-md-4">
            <?= $form->field($model, 'total_puntos')->textInput(['readonly' => true, 'id' => 'txt-total', 'class' => 'form-control fw-bold text-center fs-4 text-primary'])->label('PUNTUACIÓN TOTAL') ?>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold">Dictamen Automático</label>
            <input type="text" id="txt-dictamen" class="form-control fw-bold text-center fs-4 bg-white" readonly value="Pendiente">
        </div>
        <div class="col-md-4 text-end">
            <?= Html::submitButton('Guardar Evaluación', ['class' => 'btn btn-success btn-lg w-100']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
// Script en JavaScript para calcular los puntos en tiempo real en la pantalla
$script = <<< JS
function calcularTotal() {
    let total = 0;
    $('.sum-criterio').each(function() {
        total += parseInt($(this).val()) || 0;
    });
    
    // Asignar el total al campo del formulario
    $('#txt-total').val(total);
    
    // Validar el mínimo aprobado por el TecNM (70 puntos)
    if(total >= 70) {
        $('#txt-dictamen').val('APROBADO').css('color', 'green');
    } else {
        $('#txt-dictamen').val('RECHAZADO').css('color', 'red');
    }
}

// Ejecutar cada vez que el usuario cambie una opción
$('.sum-criterio').on('change', function() {
    calcularTotal();
});

// Ejecutar al cargar la página por primera vez
calcularTotal();
JS;
$this->registerJs($script);
?>
