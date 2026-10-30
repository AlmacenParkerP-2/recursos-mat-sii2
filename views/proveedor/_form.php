<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Proveedor $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="proveedor-form card shadow-sm p-4">
    <h4 class="text-dark border-bottom pb-2 mb-3">Datos de la Empresa / Proveedor</h4>

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'nombre_empresa')->textInput(['maxlength' => true])->label('Nombre de la Empresa') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'rfc')->textInput(['maxlength' => true])->label('RFC') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'domicilio')->textInput(['maxlength' => true])->label('Domicilio Completo') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'telefono')->textInput(['maxlength' => true])->label('Teléfono de Contacto') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'correo_electronico')->textInput(['maxlength' => true, 'type' => 'email'])->label('Correo Electrónico') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'contacto_comercial')->textInput(['maxlength' => true])->label('Contacto Comercial (Nombre)') ?>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-4">
            <?= $form->field($model, 'estatus')->dropDownList([
                'Pendiente' => 'Pendiente',
                'Aprobado F1' => 'Aprobado F1',
                'Rechazado F1' => 'Rechazado F1',
            ], ['class' => 'form-select'])->label('Estatus del Registro') ?>
        </div>
    </div>

    <div class="form-group mt-4 text-end">
        <?= Html::submitButton('Guardar Cambios', ['class' => 'btn btn-success btn-lg']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
