<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "carrinho".
 *
 * @property int $id_carrinho
 * @property int $id_utilizador
 * @property int $id_perfume
 * @property int $quantidade
 * @property string|null $data_adicao
 *
 * @property Perfumes $perfumes
 * @property Utilizadores $utilizadores
 */
class Carrinho extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'carrinho';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['quantidade'], 'default', 'value' => 1],
            [['id_utilizador', 'id_perfume'], 'required'],
            [['id_utilizador', 'id_perfume', 'quantidade'], 'integer'],
            [['data_adicao'], 'safe'],
            [['id_utilizador', 'id_perfume'], 'unique', 'targetAttribute' => ['id_utilizador', 'id_perfume']],
            [['id_perfume'], 'exist', 'skipOnError' => true, 'targetClass' => Perfumes::class, 'targetAttribute' => ['id_perfume' => 'id_perfume']],
            [['id_utilizador'], 'exist', 'skipOnError' => true, 'targetClass' => Utilizadores::class, 'targetAttribute' => ['id_utilizador' => 'id_utilizador']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_carrinho' => 'Id Carrinho',
            'id_utilizador' => 'Id Utilizador',
            'id_perfume' => 'Id Perfume',
            'quantidade' => 'Quantidade',
            'data_adicao' => 'Data Adicao',
        ];
    }

    /**
     * Gets query for [[Perfumes]].
     *
     * @return \yii\db\ActiveQuery|perfumesQuery
     */
    public function getPerfumes()
    {
        return $this->hasOne(Perfumes::class, ['id_perfume' => 'id_perfume']);
    }

    /**
     * Gets query for [[Utilizadores]].
     *
     * @return \yii\db\ActiveQuery|UtilizadoresQuery
     */
    public function getUtilizadores()
    {
        return $this->hasOne(Utilizadores::class, ['id_utilizador' => 'id_utilizador']);
    }

    /**
     * {@inheritdoc}
     * @return CarrinhoQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new CarrinhoQuery(get_called_class());
    }

}
