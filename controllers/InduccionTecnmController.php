<?php

namespace app\controllers;

use Yii;
use app\models\InduccionTecnm;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class InduccionTecnmController extends Controller
{
    public function actionCreate($proveedor_id = null, $renovacion_id = null)
    {
        $idProv = $proveedor_id ?? $_GET['proveedor_id'] ?? null;
        $renovacion = $renovacion_id ? InduccionTecnm::findOne($renovacion_id) : null;

        if ($this->request->isPost) {
            $personasPost = Yii::$app->request->post('Personas', []);
            $rutaBase = Yii::getAlias('@webroot/uploads/');
            if (!is_dir($rutaBase)) {
                mkdir($rutaBase, 0777, true);
            }

            $guardados = 0;

            foreach ($personasPost as $index => $datos) {
                $nombre = trim($datos['nombre'] ?? '');
                $fileVideo = UploadedFile::getInstanceByName("Personas[$index][archivo_video]");
                $fileId = UploadedFile::getInstanceByName("Personas[$index][archivo_identificacion]");

                if (!empty($nombre) && $fileVideo && $fileId) {
                    // Si es renovación de una persona existente, actualizamos su registro; si no, creamos uno nuevo
                    $registro = ($renovacion && $index == 0) ? $renovacion : new InduccionTecnm();
                    $registro->proveedor_id = $idProv;
                    $registro->nombres_personas = $nombre;

                    $sufijo = $idProv . '_' . $index . '_' . time();
                    $nombreVideo = 'video_' . $sufijo . '.' . $fileVideo->extension;
                    $nombreId = 'id_' . $sufijo . '.' . $fileId->extension;

                    $fileVideo->saveAs($rutaBase . $nombreVideo);
                    $fileId->saveAs($rutaBase . $nombreId);

                    $registro->evidencia_video = 'uploads/' . $nombreVideo;
                    $registro->evidencia_identificacion = 'uploads/' . $nombreId;
                    $registro->fecha_registro = date('Y-m-d H:i:s'); // Inicia vigencia de 1 año para esta persona

                    if ($registro->save(false)) {
                        $guardados++;
                    }
                }
            }

            if ($guardados > 0) {
                $proveedor = \app\models\Proveedor::findOne($idProv);
                if ($proveedor) {
                    $proveedor->estatus = 'Aprobado en Catálogo';
                    $proveedor->save(false);
                }

                Yii::$app->session->setFlash('success', "⭐ Se guardó correctamente la evidencia y vigencia anual de {$guardados} persona(s).");
                return $this->redirect(['proveedor/view', 'id' => $idProv]);
            } else {
                Yii::$app->session->setFlash('error', '⚠️ Debes llenar el nombre y subir ambas imágenes (video e identificación) para cada persona.');
            }
        }

        return $this->render('create', [
            'proveedor_id' => $idProv,
            'renovacion' => $renovacion,
        ]);
    }

    public function actionView($id)
    {
        $registro = InduccionTecnm::findOne($id);
        if (!$registro) {
            throw new NotFoundHttpException('El registro de inducción no existe.');
        }

        // Obtener todas las personas registradas para este proveedor
        $personas = InduccionTecnm::find()
            ->where(['proveedor_id' => $registro->proveedor_id])
            ->orderBy(['id' => SORT_ASC])
            ->all();

        return $this->render('view', [
            'personas' => $personas,
            'proveedor_id' => $registro->proveedor_id,
        ]);
    }
}
    