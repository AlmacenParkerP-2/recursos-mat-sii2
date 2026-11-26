<?php

namespace app\controllers;

use Yii;
use app\models\InduccionTecnm;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class InduccionTecnmController extends Controller
{
    public function actionCreate($proveedor_id = null)
    {
        $model = new InduccionTecnm();

        if ($proveedor_id !== null) {
            $model->proveedor_id = $proveedor_id;
        } elseif (isset($_GET['proveedor_id'])) {
            $model->proveedor_id = $_GET['proveedor_id'];
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->archivo_video = UploadedFile::getInstance($model, 'archivo_video');
                $model->archivo_identificacion = UploadedFile::getInstance($model, 'archivo_identificacion');

                if ($model->archivo_video && $model->archivo_identificacion && !empty($model->nombres_personas)) {
                    $rutaBase = Yii::getAlias('@webroot/uploads/');
                    if (!is_dir($rutaBase)) {
                        mkdir($rutaBase, 0777, true);
                    }

                    $nombreVideo = 'video_' . $model->proveedor_id . '_' . time() . '.' . $model->archivo_video->extension;
                    $nombreId = 'id_' . $model->proveedor_id . '_' . time() . '.' . $model->archivo_identificacion->extension;

                    $model->archivo_video->saveAs($rutaBase . $nombreVideo);
                    $model->archivo_identificacion->saveAs($rutaBase . $nombreId);

                    $model->evidencia_video = 'uploads/' . $nombreVideo;
                    $model->evidencia_identificacion = 'uploads/' . $nombreId;

                    if ($model->save(false)) {
                        // Al terminar la inducción, el proveedor queda Aprobado en el Catálogo Oficial
                        $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                        if ($proveedor) {
                            $proveedor->estatus = 'Aprobado en Catálogo';
                            $proveedor->save(false);
                        }

                        Yii::$app->session->setFlash('success', '⭐ ¡Proceso Terminado! El proveedor completó la inducción y ya forma parte del Catálogo Oficial (FO-04).');
                        return $this->redirect(['proveedor/view', 'id' => $model->proveedor_id]);
                    }
                } else {
                    Yii::$app->session->setFlash('error', '⚠️ Todos los campos y ambas imágenes son obligatorios.');
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionView($id)
    {
        $model = InduccionTecnm::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('El registro de inducción no existe.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }
}
