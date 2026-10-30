<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "evaluacion_proveedor".
 *
 * @property int $id
 * @property int $proveedor_id
 * @property string $fecha
 * @property int $criterio_1
 * @property int $criterio_2
 * @property int $total_puntos
 * @property string|null $comentarios
 * @property string|null $firma_jefe
 *
 * @property Proveedor $proveedor
 */
class EvaluacionProveedor extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'evaluacion_proveedor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['comentarios', 'firma_jefe'], 'default', 'value' => null],
            [['proveedor_id', 'fecha', 'criterio_1', 'criterio_2', 'total_puntos'], 'required'],
            [['proveedor_id', 'criterio_1', 'criterio_2', 'total_puntos'], 'integer'],
            [['fecha'], 'safe'],
            [['comentarios'], 'string'],
            [['firma_jefe'], 'string', 'max' => 255],
            [['proveedor_id'], 'exist', 'skipOnError' => true, 'targetClass' => Proveedor::class, 'targetAttribute' => ['proveedor_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'proveedor_id' => 'Proveedor ID',
            'fecha' => 'Fecha',
            'criterio_1' => 'Criterio 1',
            'criterio_2' => 'Criterio 2',
            'total_puntos' => 'Total Puntos',
            'comentarios' => 'Comentarios',
            'firma_jefe' => 'Firma Jefe',
        ];
    }

    /**
     * Gets query for [[Proveedor]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProveedor()
    {
        return $this->hasOne(Proveedor::class, ['id' => 'proveedor_id']);
    }

}
