<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\EvaluacionProveedor $model */

$this->title = 'Create Evaluacion Proveedor';
$this->params['breadcrumbs'][] = ['label' => 'Evaluacion Proveedors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="evaluacion-proveedor-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
