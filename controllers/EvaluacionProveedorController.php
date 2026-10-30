<?php

namespace app\controllers;

use Yii;
use app\models\EvaluacionProveedor;
use app\models\EvaluacionProveedorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * EvaluacionProveedorController implementa las acciones CRUD para el modelo EvaluacionProveedor.
 */
class EvaluacionProveedorController extends Controller
{
    /**
     * @inheritDoc
     */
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

    /**
     * Muestra la lista de evaluaciones.
     */
    public function actionIndex()
    {
        $searchModel = new EvaluacionProveedorSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Muestra una sola evaluación.
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Crea una nueva evaluación de desempeño (FO-02).
     */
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
                
                // Cálculo estricto usando criterio_1 al criterio_4
                $model->total_puntos = (int)$model->criterio_1 + (int)$model->criterio_2 + (int)$model->criterio_3 + (int)$model->criterio_4;
                $model->dictamen = ($model->total_puntos >= 70) ? 'Aprobado' : 'Rechazado';
                
                // Guardado directo forzado sin trabas invisibles
                if ($model->save(false)) {
                    
                    // Sincronizar estatus en la tabla maestra
                    $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                    if ($proveedor) {
                        $proveedor->estatus = 'Evaluado FO-02';
                        $proveedor->save(false);
                    }
                    
                    Yii::$app->session->setFlash('success', '✔️ Paso 2 Registrado con éxito. Procede con la Requisición de Bienes.');
                    
                    return $this->redirect(['proveedor/view', 'id' => $model->proveedor_id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Modifica una evaluación existente.
     */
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

    /**
     * Elimina una evaluación.
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Busca el modelo basado en su llave primaria.
     */
    protected function findModel($id)
    {
        if (($model = EvaluacionProveedor::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La página solicitada no existe.');
    }
}
