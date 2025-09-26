<?php
use yii\helpers\Html;
use yii\widgets\ListView;

$this->title = 'Книги';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?= !Yii::$app->user->isGuest
    ? Html::a('Добавить книгу', ['book/create'], ['class' => 'btn btn-secondary'])
    : ''
?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => function ($book) {
        $authors = implode(', ', \yii\helpers\ArrayHelper::getColumn($book->authors, 'full_name'));
        return "<div class='book-item'>
                    <h3>" . Html::a(Html::encode($book->title), ['book/view', 'id' => $book->id]) . "</h3>
                    <p>Авторы: " . Html::encode($authors) . "</p>
                    <p>Год: " . Html::encode($book->year) . "</p>
                    <p>" . Html::encode($book->description) . "</p>"
            . ($book->cover_path ? Html::img($book->cover_path, ['width'=>100]) : '') .
            "</div>";
    },
]); ?>
