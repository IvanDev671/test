<?php
/** @var yii\web\View $this */
/** @var Exception $exception */
use yii\helpers\Html;

$this->title = 'Ошибка';

if ($exception !== null) {
    echo "<h1>Ошибка: " . Html::encode($exception->getCode()) . "</h1>";
    echo "<p>" . Html::encode($exception->getMessage()) . "</p>";
} else {
    echo "<h1>Произошла ошибка</h1>";
}