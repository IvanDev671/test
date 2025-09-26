<?php
use yii\helpers\Html;

$this->title = $model->full_name;
?>

    <h1><?= Html::encode($model->full_name) ?></h1>

    <h3>Книги:</h3>
    <ul>
        <?php foreach ($model->books as $book): ?>
            <li><?= Html::a(Html::encode($book->title), ['book/view', 'id'=>$book->id]) ?></li>
        <?php endforeach; ?>
    </ul>

<?php if (Yii::$app->user->isGuest): ?>
    <form method="post" action="<?= \yii\helpers\Url::to(['author/subscribe', 'author_id'=>$model->id]) ?>">
        <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
        <input type="text" name="phone" placeholder="Введите номер телефона для подписки" required>
        <button type="submit" class="btn btn-success">Подписаться</button>
    </form>

<?php else: ?>
    <?= Html::a('Подписаться', ['author/subscribe', 'author_id'=>$model->id], ['class'=>'btn btn-success']) ?>
<?php endif; ?>