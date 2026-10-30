    public function actionCreate($proveedor_id = null)
    {
        $model = new RequisicionBienes();

        if ($proveedor_id) {
            $model->proveedor_id = $proveedor_id;
        }

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                // Actualizar el estatus global del proveedor a "Requisitado FO-03"
                $proveedor = \app\models\Proveedor::findOne($model->proveedor_id);
                if ($proveedor) {
                    $proveedor->estatus = 'Requisitado FO-03';
                    $proveedor->save(false);
                }
                return $this->redirect(['proveedor/view', 'id' => $model->proveedor_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }
