<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="container mt-5" style="max-width:400px">

<div class="card shadow-sm">
<div class="card-body">

<h4 class="text-center mb-4">Login ART</h4>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'username')->textInput() ?>
<?= $form->field($model, 'password')->passwordInput() ?>

<div class="d-grid">
    <button class="btn btn-success">Login</button>
</div>

<?php ActiveForm::end(); ?>

</div>
</div>

</div>