<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\SeleccionProveedorSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="seleccion-proveedor-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'proveedor_id') ?>

    <?= $form->field($model, 'fecha') ?>

    <?= $form->field($model, 'criterio_1') ?>

    <?= $form->field($model, 'criterio_2') ?>

    <?php // echo $form->field($model, 'criterio_3') ?>

    <?php // echo $form->field($model, 'criterio_4') ?>

    <?php // echo $form->field($model, 'criterio_5') ?>

    <?php // echo $form->field($model, 'criterio_6') ?>

    <?php // echo $form->field($model, 'criterio_7') ?>

    <?php // echo $form->field($model, 'criterio_8') ?>

    <?php // echo $form->field($model, 'total_puntos') ?>

    <?php // echo $form->field($model, 'comentarios') ?>

    <?php // echo $form->field($model, 'firma_jefe') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
