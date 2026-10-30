<?php

use app\models\SeleccionProveedor;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\SeleccionProveedorSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Seleccion Proveedors';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="seleccion-proveedor-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Seleccion Proveedor', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'proveedor_id',
            'fecha',
            'criterio_1',
            'criterio_2',
            //'criterio_3',
            //'criterio_4',
            //'criterio_5',
            //'criterio_6',
            //'criterio_7',
            //'criterio_8',
            //'total_puntos',
            //'comentarios:ntext',
            //'firma_jefe',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, SeleccionProveedor $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
