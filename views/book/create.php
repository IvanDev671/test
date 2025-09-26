<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Добавление книги';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin([
    'options' => ['enctype' => 'multipart/form-data']
]); ?>

<?= $form->field($model, 'title')->textInput() ?>
<?= $form->field($model, 'year')->textInput() ?>
<?= $form->field($model, 'isbn')->textInput() ?>
<?= $form->field($model, 'description')->textarea() ?>

<?php if (!$model->isNewRecord && $model->cover_path): ?>
    <div class="mb-3">
        <label>Текущая обложка:</label><br>
        <?= Html::img($model->cover_path, ['width' => 150]) ?>
    </div>
<?php endif; ?>

<?= $form->field($model, 'coverFile')->fileInput() ?>

<?= $form->field($model, 'authorIds')->listBox($authorsList, ['multiple' => true]) ?>

<div class="form-group">
    <?= Html::submitButton('Добавить', ['class'=>'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
