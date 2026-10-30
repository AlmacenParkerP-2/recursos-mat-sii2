<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\SeleccionProveedor $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Seleccion Proveedors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="seleccion-proveedor-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'proveedor_id',
            'fecha',
            'criterio_1',
            'criterio_2',
            'criterio_3',
            'criterio_4',
            'criterio_5',
            'criterio_6',
            'criterio_7',
            'criterio_8',
            'total_puntos',
            'comentarios:ntext',
            'firma_jefe',
        ],
    ]) ?>

</div>
