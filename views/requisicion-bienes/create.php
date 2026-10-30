<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\RequisicionBienes $model */

$this->title = 'Create Requisicion Bienes';
$this->params['breadcrumbs'][] = ['label' => 'Requisicion Bienes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicion-bienes-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
