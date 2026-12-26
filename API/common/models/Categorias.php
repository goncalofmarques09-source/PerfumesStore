<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "categorias".
 *
 * @property int $id_categoria
 * @property string $nome_categoria
 * @property string|null $descricao
 *
 * @property Perfumes[] $perfumes
 */
class Categorias extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'categorias';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descricao'], 'default', 'value' => null],
            [['nome_categoria'], 'required'],
            [['descricao'], 'string'],
            [['nome_categoria'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_categoria' => 'Id Categoria',
            'nome_categoria' => 'Nome Categoria',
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
        return $this->hasMany(Perfumes::class, ['id_categoria' => 'id_categoria']);
    }

    /**
     * {@inheritdoc}
     * @return CategoriasQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new CategoriasQuery(get_called_class());
    }

}
