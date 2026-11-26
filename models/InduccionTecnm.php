<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

class InduccionTecnm extends \yii\db\ActiveRecord
{
    /** @var UploadedFile */
    public $archivo_video;
    /** @var UploadedFile */
    public $archivo_identificacion;

    public static function tableName()
    {
        return 'induccion_tecnm';
    }

    public function rules()
    {
        return [
            [['proveedor_id', 'nombres_personas'], 'required', 'message' => 'Este campo es obligatorio.'],
            [['proveedor_id'], 'integer'],
            [['nombres_personas'], 'string'],
            [['evidencia_video', 'evidencia_identificacion'], 'string', 'max' => 255],
            [['archivo_video', 'archivo_identificacion'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg, jpeg', 'message' => 'Debe subir una imagen válida (JPG o PNG).'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'proveedor_id' => 'Proveedor',
            'nombres_personas' => 'Nombres de las personas que vieron el video',
            'archivo_video' => 'Imagen de evidencia (Viendo el video)',
            'archivo_identificacion' => 'Imagen de Identificación Oficial (INE / Credencial)',
        ];
    }

    public function getProveedor()
    {
        return $this->hasOne(Proveedor::class, ['id' => 'proveedor_id']);
    }
}
