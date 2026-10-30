    public function actionCreate($proveedor_id = null)
    {
        $model = new SeleccionProveedor();

        if ($proveedor_id) {
            $model->proveedor_id = $proveedor_id;
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                // Calcular el total en el servidor antes de guardar para mayor seguridad
                $model->total_puntos = (int)$model->criterio_1 + (int)$model->criterio_2 + (int)$model->criterio_3 + (int)$model->criterio_4 + (int)$model->criterio_5 + (int)$model->criterio_6 + (int)$model->criterio_7;
                
                if ($model->save()) {
                    // Actualizar estatus del proveedor a "Evaluado F1"
                    $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                    if ($proveedor) {
                        $proveedor->estatus = ($model->total_puntos >= 70) ? 'Aprobado F1' : 'Rechazado F1';
                        $proveedor->save(false); // Guardar cambio de estatus rápido
                    }
                    
                    // Redireccionar directo a la ficha del proveedor para ver el Paso 1 completado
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
