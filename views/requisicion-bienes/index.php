<?php

use app\models\RequisicionBienes;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RequisicionBienesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Requisicion Bienes';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="requisicion-bienes-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Requisicion Bienes', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'proveedor_id',
            'fecha_solicitud',
            'area_solicitante',
            'descripcion_bienes:ntext',
            //'cantidad',
            //'unidad_medida',
            //'estatus_requisicion',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, RequisicionBienes $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
