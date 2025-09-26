<?php
use yii\helpers\Html;

$this->title = $model->title;
?>

    <h1><?= Html::encode($model->title) ?></h1>

    <?= !Yii::$app->user->isGuest
        ? Html::a('Редактировать', ['book/update', 'id' => $model->id ], ['class' => 'btn btn-secondary'])
        : ''
    ?>

    <p><strong>Год:</strong> <?= Html::encode($model->year) ?></p>
    <p><strong>ISBN:</strong> <?= Html::encode($model->isbn) ?></p>
    <p><strong>Описание:</strong> <?= Html::encode($model->description) ?></p>

    <p><strong>Авторы:</strong>
        <?php foreach ($model->authors as $author): ?>
            <?= Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]) ?>
        <?php endforeach; ?>
    </p>

<?php if ($model->cover_path): ?>
    <p><?= Html::img($model->cover_path, ['width'=>150]) ?></p>
<?php endif; ?>