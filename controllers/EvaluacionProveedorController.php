<?php

namespace app\controllers;

use Yii;
use app\models\EvaluacionProveedor;
use app\models\EvaluacionProveedorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class EvaluacionProveedorController extends Controller
{
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new EvaluacionProveedorSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate($proveedor_id = null)
    {
        $model = new EvaluacionProveedor();

        if ($proveedor_id !== null) {
            $model->proveedor_id = $proveedor_id;
        } elseif (isset($_GET['proveedor_id'])) {
            $model->proveedor_id = $_GET['proveedor_id'];
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->total_puntos = (int)$model->criterio_1 + (int)$model->criterio_2;
                
                if ($model->save(false)) {
                    $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                    if ($proveedor) {
                        $proveedor->estatus = 'Evaluado FO-02';
                        $proveedor->save(false);
                    }
                    
                    Yii::$app->session->setFlash('success', '✔️ Paso 2 Completado. Procede con el Video de Inducción al TecNM.');
                    return $this->redirect(['induccion-tecnm/create', 'proveedor_id' => $model->proveedor_id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = EvaluacionProveedor::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La página de evaluación solicitada no existe.');
    }
}
