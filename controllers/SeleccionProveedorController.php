<?php

namespace app\controllers;

use Yii;
use app\models\EvaluacionProveedor;
use app\models\EvaluacionProveedorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * EvaluacionProveedorController implements the CRUD actions for EvaluacionProveedor model.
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
     * Lists all EvaluacionProveedor models.
     * @return string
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
     * Displays a single EvaluacionProveedor model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new EvaluacionProveedor model.
     * Includes database field mapping, forced save protocol, and workflow redirection.
     * @return string|\yii\web\Response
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
                
                // Cálculo estricto en el servidor usando los nombres reales de tus columnas
                $model->total_puntos = (int)$model->calidad_producto + (int)$model->tiempo_entrega + (int)$model->cumplimiento_cantidades + (int)$model->servicio_postventa;
                $model->dictamen = ($model->total_puntos >= 70) ? 'Aprobado' : 'Rechazado';
                
                // Guardado directo e ignorado de validaciones silenciosas de Yii2
                if ($model->save(false)) {
                    
                    // Sincronizar el estatus en la tabla maestra del proveedor
                    $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                    if ($proveedor) {
                        $proveedor->estatus = 'Evaluado FO-02';
                        $proveedor->save(false);
                    }
                    
                    Yii::$app->session->setFlash('success', '✔️ Paso 2 Procesado y Registrado de manera exitosa.');
                    
                    // Redireccionar al usuario de vuelta a la ficha del proveedor para ver el Paso 3 liberado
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
     * Updates an existing EvaluacionProveedor model.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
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
     * Deletes an existing EvaluacionProveedor model.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the EvaluacionProveedor model based on its primary key value.
     * @param int $id ID
     * @return EvaluacionProveedor the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = EvaluacionProveedor::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La página solicitada no existe.');
    }
}
