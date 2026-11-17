<?php

namespace app\models;

use Yii;

class Proveedor extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'proveedor';
    }

    public function rules()
    {
        return [
            [['nombre_empresa', 'rfc', 'domicilio', 'telefono', 'correo_electronico', 'actividad_comercial'], 'required', 'message' => 'Este campo es obligatorio.'],
            [['nombre_empresa', 'domicilio', 'correo_electronico', 'estatus', 'actividad_comercial'], 'string', 'max' => 255],
            [['rfc', 'telefono'], 'string', 'max' => 20],
            [['estatus'], 'default', 'value' => 'Pendiente'],
            [['ciudad', 'propietario_legal', 'contacto_comercial', 'created_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre_empresa' => 'Nombre de la Empresa',
            'rfc' => 'RFC',
            'domicilio' => 'Domicilio',
            'telefono' => 'Teléfono',
            'correo_electronico' => 'Correo Electrónico',
            'actividad_comercial' => 'Actividad Comercial',
            'estatus' => 'Estatus',
        ];
    }
}
