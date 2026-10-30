<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\RequisicionBienes $model */
/** @var yii\widgets\ActiveForm $form */

// Captura el ID del proveedor desde la barra de direcciones automáticamente
if (isset($_GET['proveedor_id'])) {
    $model->proveedor_id = $_GET['proveedor_id'];
}
?>

<div class="requisicion-bienes-form card shadow-sm p-4 border-0">
    <h3 class="text-dark border-bottom pb-2 mb-4 fw-bold">FORMATO: REQUISICIÓN DE BIENES Y SERVICIOS (SGI-ITM-AD-FO-03)</h3>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row bg-light p-3 rounded mb-4">
        <div class="col-md-4">
            <?= $form->field($model, 'proveedor_id')->textInput(['readonly' => true, 'class' => 'form-control bg-white fw-bold text-secondary'])->label('ID Proveedor Asignado') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'fecha_solicitud')->textInput(['type' => 'date', 'value' => date('Y-m-d'), 'class' => 'form-control fw-bold'])->label('Fecha de Solicitud') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'area_solicitante')->dropDownList([
                'Dirección' => 'Dirección',
                'Subdirección Académica' => 'Subdirección Académica',
                'Recursos Materiales y Servicios' => 'Recursos Materiales y Servicios',
                'Sistemas y Computación' => 'Sistemas y Computación',
                'Ciencias de la Tierra' => 'Ciencias de la Tierra',
                'Ingeniería Industrial' => 'Ingeniería Industrial',
            ], ['prompt' => '-- Seleccione el Área --', 'class' => 'form-select fw-bold'])->label('Área o Depto. Solicitante') ?>
        </div>
    </div>

    <h5 class="text-primary mb-3 fw-bold">📋 Detalles de los Bienes o Servicios Requeridos</h5>
    
    <div class="row">
        <div class="col-md-12 mb-3">
            <?= $form->field($model, 'descripcion_bienes')->textarea(['rows' => 4, 'placeholder' => 'Escribe de manera detallada los artículos o servicios solicitados...'])->label('Descripción Detallada') ?>
        </div>
    </div>

    <div class="row align-items-center">
        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'cantidad')->textInput(['type' => 'number', 'min' => 1, 'class' => 'form-control fw-bold text-center fs-5 text-primary'])->label('Cantidad Solicitada') ?>
        </div>
        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'unidad_medida')->dropDownList([
                'Pieza' => 'Pieza / Pza',
                'Caja' => 'Caja',
                'Paquete' => 'Paquete',
                'Litro' => 'Litro',
                'Servicio' => 'Servicio Integral',
            ], ['class' => 'form-select fw-bold'])->label('Unidad de Medida') ?>
        </div>
        <div class="col-md-4 mb-3 text-end">
            <label class="form-label d-block text-white">Acción</label>
            <?= Html::submitButton('💾 Guardar Requisición FO-03', ['class' => 'btn btn-primary bg-tecnm border-0 btn-lg w-100 fw-bold py-3 shadow-sm']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
