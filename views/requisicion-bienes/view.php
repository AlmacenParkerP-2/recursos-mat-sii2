<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\RequisicionBienes $model */
/** @var yii\widgets\ActiveForm $form */

if (isset($_GET['proveedor_id'])) {
    $model->proveedor_id = $_GET['proveedor_id'];
}
?>

<div class="requisicion-bienes-form card shadow-sm p-4">
    <h4 class="text-dark border-bottom pb-2 mb-3">FORMATO: REQUISICIÓN DE BIENES Y SERVICIOS (SGI-ITM-AD-FO-03)</h4>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'proveedor_id')->textInput(['readonly' => true])->label('ID Proveedor Asignado') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'fecha_solicitud')->textInput(['type' => 'date', 'value' => date('Y-m-d')])->label('Fecha de Solicitud') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'area_solicitante')->dropDownList([
                'Dirección' => 'Dirección',
                'Subdirección Académica' => 'Subdirección Académica',
                'Recursos Materiales y Servicios' => 'Recursos Materiales y Servicios',
                'Sistemas y Computación' => 'Sistemas y Computación',
                'Ciencias de la Tierra' => 'Ciencias de la Tierra',
                'Ingeniería Industrial' => 'Ingeniería Industrial',
            ], ['prompt' => 'Seleccione el Área--', 'class' => 'form-select'])->label('Área o Depto. Solicitante') ?>
        </div>
    </div>

    <h5 class="text-secondary mt-3">Detalle de los Bienes o Servicios Requeridos</h5>
    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'descripcion_bienes')->textarea(['rows' => 3])->label('Descripción Detallada del Artículo o Servicio') ?>
        </div>
    </div>

    <div class="row align-items-center">
        <div class="col-md-4">
            <?= $form->field($model, 'cantidad')->textInput(['type' => 'number', 'min' => 1])->label('Cantidad Solicitada') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'unidad_medida')->dropDownList([
                'Pieza' => 'Pieza / Pza',
                'Caja' => 'Caja',
                'Paquete' => 'Paquete',
                'Litro' => 'Litro',
                'Servicio' => 'Servicio Integral',
            ], ['class' => 'form-select'])->label('Unidad de Medida') ?>
        </div>
        <div class="col-md-4 text-end mt-3">
            <?= Html::submitButton('Generar Requisición', ['class' => 'btn btn-primary btn-lg w-100 bg-tecnm border-0 text-white']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
