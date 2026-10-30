<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\SeleccionProveedor $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="seleccion-proveedor-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'proveedor_id')->textInput() ?>

    <?= $form->field($model, 'fecha')->textInput() ?>

    <?= $form->field($model, 'criterio_1')->textInput() ?>

    <?= $form->field($model, 'criterio_2')->textInput() ?>

    <?= $form->field($model, 'criterio_3')->textInput() ?>

    <?= $form->field($model, 'criterio_4')->textInput() ?>

    <?= $form->field($model, 'criterio_5')->textInput() ?>

    <?= $form->field($model, 'criterio_6')->textInput() ?>

    <?= $form->field($model, 'criterio_7')->textInput() ?>

    <?= $form->field($model, 'criterio_8')->textInput() ?>

    <?= $form->field($model, 'total_puntos')->textInput() ?>

    <?= $form->field($model, 'comentarios')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'firma_jefe')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
