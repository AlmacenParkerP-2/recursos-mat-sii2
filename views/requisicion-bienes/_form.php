<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\RequisicionBienes $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="requisicion-bienes-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'proveedor_id')->textInput() ?>

    <?= $form->field($model, 'fecha_solicitud')->textInput() ?>

    <?= $form->field($model, 'area_solicitante')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descripcion_bienes')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'cantidad')->textInput() ?>

    <?= $form->field($model, 'unidad_medida')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'estatus_requisicion')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
