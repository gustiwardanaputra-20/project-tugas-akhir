<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Daftar Pemesan';
?>

<div class="container" style="max-width:520px;margin-top:40px;">
  <div class="card p-4 shadow-sm">
    <h3 class="mb-3 text-center"><?= Html::encode($this->title) ?></h3>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nama')
        ->textInput(['placeholder'=>'Nama Lengkap']) ?>

    <?= $form->field($model, 'email')
        ->input('email',['placeholder'=>'Email']) ?>

    <?= $form->field($model, 'nohp')
        ->textInput(['placeholder'=>'No. HP']) ?>

    <?= $form->field($model, 'wilayah')
        ->dropDownList([
            'Jakarta Timur'=>'Jakarta Timur',
            'Jakarta Barat'=>'Jakarta Barat',
            'Jakarta Selatan'=>'Jakarta Selatan',
            'Jakarta Utara'=>'Jakarta Utara',
            'Jakarta Pusat'=>'Jakarta Pusat'
        ], ['prompt'=>'Pilih Wilayah']) ?>

    <!-- ✅ FIX PASSWORD (INI YANG PENTING) -->
    <?= $form->field($model, 'password')
        ->passwordInput(['placeholder'=>'Password']) ?>

    <div class="d-grid">
      <?= Html::submitButton('Daftar Sekarang', [
          'class'=>'btn btn-outline-primary'
      ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <div class="mt-3 text-center">
      Sudah punya akun? <?= Html::a('Login', ['login']) ?>
    </div>
  </div>
</div>