<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;

class ErrorController extends Controller
{
    public function actionIndex()
    {
        $exception = Yii::$app->errorHandler->exception;

        if ($exception !== null) {
            return $this->render('index', ['exception' => $exception]);
        }

        return $this->render('index', ['exception' => null]);
    }
}