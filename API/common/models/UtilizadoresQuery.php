<?php

namespace common\models;

/**
 * This is the ActiveQuery class for [[Utilizadores]].
 *
 * @see Utilizadores
 */
class UtilizadoresQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Utilizadores[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Utilizadores|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
