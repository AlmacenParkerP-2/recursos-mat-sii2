<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Proveedor $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="proveedor-form card shadow-sm p-4 border-0">
    <h4 class="text-dark border-bottom pb-2 mb-4 fw-bold">Registro de Empresa / Proveedor</h4>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-8 mb-3">
            <?= $form->field($model, 'nombre_empresa')->textInput(['maxlength' => true])->label('Nombre o Razón Social de la Empresa') ?>
        </div>
        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'rfc')->textInput(['maxlength' => true])->label('RFC') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 mb-3">
            <?= $form->field($model, 'domicilio')->textInput(['maxlength' => true])->label('Domicilio Completo') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'telefono')->textInput(['maxlength' => true])->label('Teléfono de Contacto') ?>
        </div>
        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'correo_electronico')->textInput(['maxlength' => true, 'type' => 'email'])->label('Correo Electrónico') ?>
        </div>
        <div class="col-md-4 mb-3">
            <?= $form->field($model, 'actividad_comercial')->dropDownList([
                'Papelería y Artículos de Oficina' => 'Papelería y Artículos de Oficina',
                'Equipo de Cómputo y Tecnología' => 'Equipo de Cómputo y Tecnología',
                'Material de Limpieza y Mantenimiento' => 'Material de Limpieza y Mantenimiento',
                'Ferretería, Eléctrico y Plomería' => 'Ferretería, Eléctrico y Plomería',
                'Mobiliario y Equipo de Oficina' => 'Mobiliario y Equipo de Oficina',
                'Servicios Generales y Mantenimiento' => 'Servicios Generales y Mantenimiento',
                'Insumos de Laboratorio y Taller' => 'Insumos de Laboratorio y Taller',
                'Alimentos y Cafetería' => 'Alimentos y Cafetería',
            ], ['prompt' => '-- Seleccione Actividad Comercial --', 'class' => 'form-select'])->label('Actividad Comercial') ?>
        </div>
    </div>

    <div class="form-group mt-4 text-end">
        <?= Html::submitButton('💾 Guardar Proveedor', ['class' => 'btn btn-success bg-tecnm border-0 btn-lg px-5']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
