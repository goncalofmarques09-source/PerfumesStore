<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "utilizadores".
 *
 * @property int $id_utilizador
 * @property string $nome
 * @property string $email
 * @property string $password
 * @property string|null $data_registo
 * @property int|null $ativo
 *
 * @property Carrinho[] $carrinhos
 * @property Favoritos[] $favoritos
 * @property Perfumes[] $perfumes
 * @property Perfumes[] $perfumes0
 */
class Utilizadores extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'utilizadores';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ativo'], 'default', 'value' => 1],
            [['nome', 'email', 'password'], 'required'],
            [['data_registo'], 'safe'],
            [['ativo'], 'integer'],
            [['nome', 'email'], 'string', 'max' => 100],
            [['password'], 'string', 'max' => 255],
            [['email'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_utilizador' => 'Id Utilizador',
            'nome' => 'Nome',
            'email' => 'Email',
            'password' => 'Password',
            'data_registo' => 'Data Registo',
            'ativo' => 'Ativo',
        ];
    }

    /**
     * Gets query for [[Carrinhos]].
     *
     * @return \yii\db\ActiveQuery|CarrinhoQuery
     */
    public function getCarrinhos()
    {
        return $this->hasMany(Carrinho::class, ['id_utilizador' => 'id_utilizador']);
    }

    /**
     * Gets query for [[Favoritos]].
     *
     * @return \yii\db\ActiveQuery|FavoritosQuery
     */
    public function getFavoritos()
    {
        return $this->hasMany(Favoritos::class, ['id_utilizador' => 'id_utilizador']);
    }

    /**
     * Gets query for [[Perfumes]].
     *
     * @return \yii\db\ActiveQuery|perfumesQuery
     */
    public function getPerfumes()
    {
        return $this->hasMany(Perfumes::class, ['id_perfume' => 'id_perfume'])->viaTable('carrinho', ['id_utilizador' => 'id_utilizador']);
    }

    /**
     * Gets query for [[Perfumes0]].
     *
     * @return \yii\db\ActiveQuery|perfumesQuery
     */
    public function getPerfumes0()
    {
        return $this->hasMany(Perfumes::class, ['id_perfume' => 'id_perfume'])->viaTable('favoritos', ['id_utilizador' => 'id_utilizador']);
    }

    /**
     * {@inheritdoc}
     * @return UtilizadoresQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new UtilizadoresQuery(get_called_class());
    }

}
