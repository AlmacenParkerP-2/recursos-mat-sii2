<?php

namespace app\controllers;

use app\models\SeleccionProveedor;
use app\models\SeleccionProveedorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use Yii;

/**
 * SeleccionProveedorController implements the CRUD actions for SeleccionProveedor model.
 */
class SeleccionProveedorController extends Controller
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
     * Lists all SeleccionProveedor models.
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new SeleccionProveedorSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single SeleccionProveedor model.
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
     * Creates a new SeleccionProveedor model.
     * Includes field enforcement and sequential wizard redirection.
     * @return string|\yii\web\Response
     */
    public function actionCreate($proveedor_id = null)
    {
        $model = new SeleccionProveedor();

        if ($proveedor_id !== null) {
            $model->proveedor_id = $proveedor_id;
        } elseif (isset($_GET['proveedor_id'])) {
            $model->proveedor_id = $_GET['proveedor_id'];
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // VALIDACIÓN: Asegurar que ningún criterio esté vacío en el servidor
                if ($model->criterio_1 === '' || $model->criterio_2 === '' || $model->criterio_3 === '' || 
                    $model->criterio_4 === '' || $model->criterio_5 === '' || $model->criterio_6 === '' || $model->criterio_7 === '') {
                    
                    Yii::$app->session->setFlash('error', '⚠️ No se puede guardar. Todos los criterios de selección deben ser contestados de forma obligatoria.');
                    return $this->render('create', ['model' => $model]);
                }

                // Cálculo matemático definitivo
                $model->total_puntos = (int)$model->criterio_1 + (int)$model->criterio_2 + (int)$model->criterio_3 + (int)$model->criterio_4 + (int)$model->criterio_5 + (int)$model->criterio_6 + (int)$model->criterio_7;
                
                if ($model->save()) {
                    // Actualizar el estatus del proveedor en la tabla maestra
                    $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                    if ($proveedor) {
                        $proveedor->estatus = ($model->total_puntos >= 70) ? 'Aprobado F1' : 'Rechazado F1';
                        $proveedor->save(false);
                    }
                    
                    // Si el proveedor fue aprobado en el Paso 1, enviarlo directo al Paso 2 (FO-02)
                    if ($model->total_puntos >= 70) {
                        Yii::$app->session->setFlash('success', '✔️ Paso 1 Guardado con éxito. Proceda con la Evaluación de Desempeño (FO-02).');
                        return $this->redirect(['evaluacion-proveedor/create', 'proveedor_id' => $model->proveedor_id]);
                    } else {
                        Yii::$app->session->setFlash('warning', '❌ Formato guardado. El proveedor no alcanzó el puntaje mínimo de aprobación (70 pts).');
                        return $this->redirect(['proveedor/view', 'id' => $model->proveedor_id]);
                    }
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
     * Updates an existing SeleccionProveedor model.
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
     * Deletes an existing SeleccionProveedor model.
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
     * Finds the SeleccionProveedor model based on its primary key value.
     * @param int $id ID
     * @return SeleccionProveedor the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = SeleccionProveedor::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La página solicitada no existe.');
    }
}

