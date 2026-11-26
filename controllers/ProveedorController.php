<?php

namespace app\controllers;

use Yii;
use app\models\Proveedor;
use app\models\ProveedorSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Html;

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

    public function actionCatalogoPdf()
    {
        $proveedores = Proveedor::find()
            ->where(['like', 'estatus', 'Aprobado'])
            ->orWhere(['like', 'estatus', 'Evaluado'])
            ->orWhere(['like', 'estatus', 'Requisitado'])
            ->all();

        $fecha = date('d / m / Y');
        $filasHtml = '';
        $totalFilas = max(19, count($proveedores));

        for ($i = 0; $i < $totalFilas; $i++) {
            $prov = isset($proveedores[$i]) ? $proveedores[$i] : null;
            $num = $i + 1;
            $nombre = $prov ? Html::encode($prov->nombre_empresa) : '';
            $rfc = $prov ? Html::encode($prov->rfc) : '';
            $domicilio = $prov ? Html::encode($prov->domicilio) : '';
            $telefono = $prov ? Html::encode($prov->telefono) : '';
            $correo = $prov ? Html::encode($prov->correo_electronico) : '';
            $actividad = ($prov && isset($prov->actividad_comercial)) ? Html::encode($prov->actividad_comercial) : '';

            $filasHtml .= '<tr>';
            $filasHtml .= '<td class="text-center">' . $num . '</td>';
            $filasHtml .= '<td>' . $nombre . '</td>';
            $filasHtml .= '<td class="text-center">' . $rfc . '</td>';
            $filasHtml .= '<td>' . $domicilio . '</td>';
            $filasHtml .= '<td class="text-center">' . $telefono . '</td>';
            $filasHtml .= '<td>' . $correo . '</td>';
            $filasHtml .= '<td>' . $actividad . '</td>';
            $filasHtml .= '</tr>';
        }

        $html = '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Catálogo FO-04</title><style>';
        $html .= '@page { size: letter landscape; margin: 1cm; }';
        $html .= 'body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; margin: 0; padding: 15px; }';
        $html .= '.header-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }';
        $html .= '.header-table td { border: 1px solid #000; padding: 5px 8px; vertical-align: middle; }';
        $html .= '.logo-box { width: 18%; text-align: center; font-weight: bold; font-size: 10px; }';
        $html .= '.title-box { width: 57%; font-size: 11px; line-height: 1.4; }';
        $html .= '.code-box { width: 25%; padding: 0 !important; }';
        $html .= '.code-table { width: 100%; border-collapse: collapse; }';
        $html .= '.code-table td { border: none; border-bottom: 1px solid #000; padding: 4px 6px; font-weight: bold; font-size: 10px; }';
        $html .= '.code-table tr:last-child td { border-bottom: none; }';
        $html .= '.instituto-title { text-align: center; font-weight: bold; font-size: 12px; margin: 8px 0; line-height: 1.4; }';
        $html .= '.fecha-row { text-align: right; font-weight: bold; margin-bottom: 8px; font-size: 11px; }';
        $html .= '.data-table { width: 100%; border-collapse: collapse; margin-bottom: 35px; }';
        $html .= '.data-table th, .data-table td { border: 1px solid #000; padding: 4px 6px; text-align: left; font-size: 10px; height: 18px; }';
        $html .= '.data-table th { background-color: #f2f2f2; text-align: center; font-weight: bold; }';
        $html .= '.text-center { text-align: center !important; }';
        $html .= '.signatures-table { width: 85%; margin: 30px auto 15px auto; border-collapse: collapse; }';
        $html .= '.signatures-table td { width: 45%; text-align: center; vertical-align: bottom; padding: 0 20px; }';
        $html .= '.signature-line { border-top: 1px solid #000; margin-top: 40px; padding-top: 5px; font-weight: bold; font-size: 10px; }';
        $html .= '.footer-format { width: 100%; display: flex; justify-content: space-between; font-weight: bold; font-size: 10px; margin-top: 15px; }';
        $html .= '@media print { .no-print { display: none !important; } }';
        $html .= '.print-bar { background: #7A1C31; color: white; padding: 10px 20px; margin-bottom: 15px; border-radius: 5px; display: flex; justify-content: space-between; align-items: center; }';
        $html .= '.btn-print { background: #fff; color: #7A1C31; border: none; padding: 8px 15px; font-weight: bold; border-radius: 4px; cursor: pointer; }';
        $html .= '</style></head><body onload="window.print()">';
        $html .= '<div class="print-bar no-print"><span><strong>Vista Previa Oficial (FO-04):</strong> Selecciona <em>"Guardar como PDF"</em> en el destino de impresión.</span><button class="btn-print" onclick="window.print()">🖨️ Descargar / Imprimir PDF</button></div>';
        $html .= '<table class="header-table"><tr><td class="logo-box">TECNM<br>Instituto Tecnológico<br>De Matamoros</td>';
        $html .= '<td class="title-box"><strong>Formato para Catálogo Proveedores Aprobados.</strong><br><br><strong>Referencia a la norma ISO 9001:2015 6.1, 7.1.1, 7.1.5.2, 8.2</strong><br><strong>Referencia a la norma ISO 14001:2015 4.2, 6.1, 7.1, 7.3, 8.1</strong></td>';
        $html .= '<td class="code-box"><table class="code-table"><tr><td>Código: SGI-ITM-AD-FO-04</td></tr><tr><td>Revisión 1</td></tr><tr><td>Hoja: 1 de 1</td></tr></table></td></tr></table>';
        $html .= '<div class="instituto-title">INSTITUTO TECNOLÓGICO DE <u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;MATAMOROS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u><br>DEPARTAMENTO DE RECURSOS MATERIALES Y SERVICIOS<br>CATÁLOGO DE PROVEEDORES APROBADOS</div>';
        $html .= '<div class="fecha-row">FECHA: <u>&nbsp;&nbsp;' . $fecha . '&nbsp;&nbsp;</u></div>';
        $html .= '<table class="data-table"><thead><tr><th style="width: 4%;">No.</th><th style="width: 22%;">Nombre del proveedor</th><th style="width: 12%;">R.F.C.</th><th style="width: 24%;">Domicilio</th><th style="width: 10%;">No. telefónico</th><th style="width: 14%;">Correo electrónico</th><th style="width: 14%;">Actividades comerciales</th></tr></thead><tbody>' . $filasHtml . '</tbody></table>';
        $html .= '<table class="signatures-table"><tr><td><div style="font-weight: bold; margin-bottom: 5px;">ELABORA</div><div class="signature-line">NOMBRE Y FIRMA</div></td><td style="width: 10%;"></td><td><div style="font-weight: bold; margin-bottom: 5px;">AUTORIZA</div><div class="signature-line">NOMBRE Y FIRMA</div></td></tr></table>';
        $html .= '<div class="footer-format"><span>SGI-ITM-AD-FO-04</span><span>Rev. 1</span></div></body></html>';

        return $html;
    }

    protected function findModel($id)
    {
        if (($model = Proveedor::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('El proveedor solicitado no existe.');
    }
}
