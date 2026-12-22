<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "pratos".
 *
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property float|null $preco
 * @property int|null $disponivel
 */
class Pratos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pratos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descricao', 'preco', 'disponivel'], 'default', 'value' => null],
            [['nome'], 'required'],
            [['preco'], 'number'],
            [['disponivel'], 'integer'],
            [['nome'], 'string', 'max' => 100],
            [['descricao'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nome' => 'Nome',
            'descricao' => 'Descricao',
            'preco' => 'Preco',
            'disponivel' => 'Disponivel',
        ];
    }

}
