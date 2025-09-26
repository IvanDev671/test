<?php
use yii\helpers\Html;

$this->title = "ТОП 10 авторов за $year год";
?>

<h1><?= Html::encode($this->title) ?></h1>

<table class="table table-bordered">
    <thead>
    <tr>
        <th>Автор</th>
        <th>Количество книг</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($authors as $author): ?>
        <tr>
            <td><?= Html::encode($author->full_name) ?></td>
            <td><?= count($author->books) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
