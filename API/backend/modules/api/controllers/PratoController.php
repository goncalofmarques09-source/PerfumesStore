<?php

namespace backend\modules\api\controllers;

use yii\rest\ActiveController;
use yii\filters\auth\HttpBasicAuth;

class PratoController extends ActiveController
{
    public $modelClass = 'common\models\Pratos';

    public $user = null;

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBasicAuth::className(),
            'auth' => [$this, 'auth']
        ];

        return $behaviors;
    }

    public function auth($username, $password)
    {
        $user = \common\models\User::findByUsername($username);

        if ($user && $user->validatePassword($password)) {
            $this->user = $user;

            return $user;
        }

        throw new \yii\web\ForbiddenHttpException(
            'No authentication'
        );
    }

    public function actionCount()
    {
        $pratosmodel = new $this->modelClass;

        $recs = $pratosmodel::find()->all();

        return [
            'count' => count($recs)
        ];
    }

    public function actionNomes()
    {
        $pratosmodel = new $this->modelClass;

        $recs = $pratosmodel::find()
            ->select(['nome'])
            ->all();

        return $recs;
    }

    public function actionPreco($id)
    {
        $pratosmodel = new $this->modelClass;

        $recs = $pratosmodel::find()
            ->select(['preco'])
            ->where(['id' => $id])
            ->one();

        return $recs;
    }

    public function actionPrecopornome($nomeprato)
    {
        $pratosmodel = new $this->modelClass;

        $recs = $pratosmodel::find()
            ->select(['preco'])
            ->where(['nome' => $nomeprato])
            ->all();

        return $recs;
    }

    public function actionDelpornome($nomeprato)
    {
        $pratomodel = new $this->modelClass;

        return $pratomodel::deleteAll([
            'nome' => $nomeprato
        ]);
    }

    public function actionPutprecopornome($nomeprato)
    {
        $novo_preco = \Yii::$app->request->post('preco');

        $prato = $this->modelClass::findOne([
            'nome' => $nomeprato
        ]);

        if ($prato) {
            $prato->preco = $novo_preco;
            $prato->save();
        } else {
            throw new \yii\web\NotFoundHttpException(
                "Nome de prato não existe"
            );
        }
    }

    public function actionPostpratovazio()
    {
        $prato = new $this->modelClass;

        $prato->id = 0;
        $prato->nome = '';
        $prato->descricao = '';
        $prato->preco = 0;
        $prato->disponivel = 0;

        $prato->save();

        return $prato;
    }

    public function actionPratosapartirdeano($ano)
    {
        $pratosmodel = new $this->modelClass;

        return $pratosmodel::find()
            ->where([
                '>=',
                'data_criacao',
                $ano . '-02-01'
            ])
            ->all();
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if ($this->user) {
            if ($this->user->id == 2) {
                if ($action === "delete" || $action === "delpornome") {
                    throw new \yii\web\ForbiddenHttpException(
                        'Proibido'
                    );
                }
            }
        }
    }
}
