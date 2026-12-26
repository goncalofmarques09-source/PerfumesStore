<?php

namespace backend\modules\api\controllers;

use yii\rest\ActiveController;
use Yii;

class PerfumesController extends ActiveController
{
    public $modelClass = 'common\models\Perfumes';

    public function actions()
    {
        $actions = parent::actions();

        unset($actions['index']);

        return $actions;
    }

    public function actionIndex()
    {
        return [
            'mensagem' => 'API PerfumeStore acessível!',
        ];
    }
}