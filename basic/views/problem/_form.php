<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Problem $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="problem-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name_problem')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description_problem')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'timestamp_problem')->textInput() ?>

    <?= $form->field($model, 'id_user')->textInput() ?>

    <?= $form->field($model, 'id_category')->textInput() ?>

    <?= $form->field($model, 'status_problem')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'photo_before')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'photo_after')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
