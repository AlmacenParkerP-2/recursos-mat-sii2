    public function actionCreate($proveedor_id = null)
    {
        $model = new RequisicionBienes();

        if ($proveedor_id !== null) {
            $model->proveedor_id = $proveedor_id;
        } elseif (isset($_GET['proveedor_id'])) {
            $model->proveedor_id = $_GET['proveedor_id'];
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // Forzar estatus por defecto de la requisición según tu base de datos
                $model->estatus_requisicion = 'Solicitado';
                
                // Guardado directo sin restricciones silenciosas de validación
                if ($model->save(false)) {
                    
                    // Actualizar el estatus global del proveedor a "Requisitado FO-03"
                    $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                    if ($proveedor) {
                        $proveedor->estatus = 'Requisitado FO-03';
                        $proveedor->save(false);
                    }
                    
                    Yii::$app->session->setFlash('success', '✔️ Paso 3: Requisición de Bienes creada correctamente en el sistema.');
                    
                    // Redireccionar automáticamente de vuelta a la ficha para ver el alta en catálogo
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
