<?php

namespace app\controllers;

use Yii;
use app\models\Proveedor;
use app\models\ProveedorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class ProveedorController extends Controller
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
        $searchModel = new ProveedorSearch();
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

    public function actionCreate()
    {
        $model = new Proveedor();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // Estatus automático por defecto al dar de alta
                $model->estatus = 'Pendiente';

                if ($model->hasAttribute('ciudad') && empty($model->ciudad)) {
                    $model->ciudad = 'Matamoros';
                }
                if ($model->hasAttribute('propietario_legal') && empty($model->propietario_legal)) {
                    $model->propietario_legal = 'Representante Legal';
                }
                if ($model->hasAttribute('contacto_comercial') && empty($model->contacto_comercial)) {
                    $model->contacto_comercial = 'Contacto Directo';
                }

                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', '✔️ Proveedor registrado exitosamente con estatus Pendiente.');
                    return $this->redirect(['view', 'id' => $model->id]);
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

        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', '✔️ Datos actualizados correctamente.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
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

    /**
     * Genera el Formato Oficial SGI-ITM-AD-FO-04 con los proveedores aprobados
     */
    public function actionCatalogoPdf()
    {
        // Obtener únicamente los proveedores que aprobaron el proceso
        $proveedores = Proveedor::find()
            ->where(['like', 'estatus', 'Aprobado'])
            ->orWhere(['like', 'estatus', 'Evaluado'])
            ->orWhere(['like', 'estatus', 'Requisitado'])
            ->all();

        // Renderizar sin el menú superior ni pie de página web para que salga limpio en PDF
        return $this->renderPartial('catalogo-pdf', [
            'proveedores' => $proveedores,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Proveedor::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('El proveedor solicitado no existe.');
    }
}
