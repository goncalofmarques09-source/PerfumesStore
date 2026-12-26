<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "perfumes".
 *
 * @property int $id_perfume
 * @property string $nome
 * @property string|null $descricao
 * @property float $preco
 * @property string|null $volume
 * @property string|null $imagem_url
 * @property int $id_marca
 * @property int $id_categoria
 *
 * @property Carrinho[] $carrinhos
 * @property Categorias $categorias
 * @property Favoritos[] $favoritos
 * @property Marcas $marcas
 * @property Utilizadores[] $utilizadors
 * @property Utilizadores[] $utilizadors0
 */
class Perfumes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'perfumes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descricao', 'volume', 'imagem_url'], 'default', 'value' => null],
            [['nome', 'preco', 'id_marca', 'id_categoria'], 'required'],
            [['descricao'], 'string'],
            [['preco'], 'number'],
            [['id_marca', 'id_categoria'], 'integer'],
            [['nome'], 'string', 'max' => 100],
            [['volume'], 'string', 'max' => 20],
            [['imagem_url'], 'string', 'max' => 255],
            [['id_categoria'], 'exist', 'skipOnError' => true, 'targetClass' => Categorias::class, 'targetAttribute' => ['id_categoria' => 'id_categoria']],
            [['id_marca'], 'exist', 'skipOnError' => true, 'targetClass' => Marcas::class, 'targetAttribute' => ['id_marca' => 'id_marca']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_perfume' => 'Id Perfume',
            'nome' => 'Nome',
            'descricao' => 'Descricao',
            'preco' => 'Preco',
            'volume' => 'Volume',
            'imagem_url' => 'Imagem Url',
            'id_marca' => 'Id Marca',
            'id_categoria' => 'Id Categoria',
        ];
    }

    /**
     * Gets query for [[Carrinhos]].
     *
     * @return \yii\db\ActiveQuery|CarrinhoQuery
     */
    public function getCarrinhos()
    {
        return $this->hasMany(Carrinho::class, ['id_perfume' => 'id_perfume']);
    }

    /**
     * Gets query for [[Categorias]].
     *
     * @return \yii\db\ActiveQuery|CategoriasQuery
     */
    public function getCategorias()
    {
        return $this->hasOne(Categorias::class, ['id_categoria' => 'id_categoria']);
    }

    /**
     * Gets query for [[Favoritos]].
     *
     * @return \yii\db\ActiveQuery|FavoritosQuery
     */
    public function getFavoritos()
    {
        return $this->hasMany(Favoritos::class, ['id_perfume' => 'id_perfume']);
    }

    /**
     * Gets query for [[Marcas]].
     *
     * @return \yii\db\ActiveQuery|MarcasQuery
     */
    public function getMarcas()
    {
        return $this->hasOne(Marcas::class, ['id_marca' => 'id_marca']);
    }

    /**
     * Gets query for [[Utilizadors]].
     *
     * @return \yii\db\ActiveQuery|UtilizadoresQuery
     */
    public function getUtilizadors()
    {
        return $this->hasMany(Utilizadores::class, ['id_utilizador' => 'id_utilizador'])->viaTable('carrinho', ['id_perfume' => 'id_perfume']);
    }

    /**
     * Gets query for [[Utilizadors0]].
     *
     * @return \yii\db\ActiveQuery|UtilizadoresQuery
     */
    public function getUtilizadors0()
    {
        return $this->hasMany(Utilizadores::class, ['id_utilizador' => 'id_utilizador'])->viaTable('favoritos', ['id_perfume' => 'id_perfume']);
    }

    /**
     * {@inheritdoc}
     *  * @return PerfumesQuery the active query used by this AR class. 
     */
    public static function find()
{
    return new PerfumesQuery(get_called_class());
}

}
