<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\RequisicionBienes $model */

$this->title = 'Update Requisicion Bienes: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Requisicion Bienes', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="requisicion-bienes-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
