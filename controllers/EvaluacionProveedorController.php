    public function actionCreate($proveedor_id = null)
    {
        $model = new EvaluacionProveedor();

        if ($proveedor_id) {
            $model->proveedor_id = $proveedor_id;
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // Cálculo de respaldo en el servidor
                $model->total_puntos = (int)$model->calidad_producto + (int)$model->tiempo_entrega + (int)$model->cumplimiento_cantidades + (int)$model->servicio_postventa;
                $model->dictamen = ($model->total_puntos >= 70) ? 'Aprobado' : 'Rechazado';
                
                if ($model->save()) {
                    // Actualizar el estatus global del proveedor a "Evaluado FO-02"
                    $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                    if ($proveedor) {
                        $proveedor->estatus = 'Evaluado FO-02';
                        $proveedor->save(false);
                    }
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
