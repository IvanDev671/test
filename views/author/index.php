<?php

use yii\helpers\Html;
use yii\widgets\ListView;

$this->title = 'Авторы';
?>
    <h1><?= Html::encode($this->title) ?></h1>

<?= !Yii::$app->user->isGuest
    ? Html::a('Добавить автора', ['author/create'], ['class' => 'btn btn-secondary'])
    : ''
?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => function ($author) {
        return "<div class='author-item'>
                    <h3>" . Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]) . "</h3>
                </div>";
    },
]); ?>