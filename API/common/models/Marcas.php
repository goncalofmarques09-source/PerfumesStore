<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "marcas".
 *
 * @property int $id_marca
 * @property string $nome_marca
 * @property string|null $descricao
 *
 * @property Perfumes[] $perfumes
 */
class Marcas extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'marcas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descricao'], 'default', 'value' => null],
            [['nome_marca'], 'required'],
            [['descricao'], 'string'],
            [['nome_marca'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_marca' => 'Id Marca',
            'nome_marca' => 'Nome Marca',
            'descricao' => 'Descricao',
        ];
    }

    /**
     * Gets query for [[Perfumes]].
     *
     * @return \yii\db\ActiveQuery|perfumesQuery
     */
    public function getPerfumes()
    {
        return $this->hasMany(Perfumes::class, ['id_marca' => 'id_marca']);
    }
}
