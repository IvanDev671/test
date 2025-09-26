<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Редактирование автора';
?>

    <h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'full_name')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class'=>'btn btn-primary']) ?>
    </div>

<?php ActiveForm::end(); ?>