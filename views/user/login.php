<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap5\ActiveForm;

$this->title = 'Login User';
?>

<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">

        <div class="card shadow-sm mt-5">
            <div class="card-body p-4">

                <h4 class="text-center fw-bold mb-4">
                    <?= Html::encode($this->title) ?>
                </h4>

                <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($model, 'email')
                    ->input('email', ['placeholder' => 'Email'])
                    ->label(false) ?>

                <?= $form->field($model, 'password')
                    ->passwordInput(['placeholder' => 'Password'])
                    ->label(false) ?>

                <?= $form->field($model, 'rememberMe')->checkbox() ?>

                <div class="d-grid mt-3">
                    <?= Html::submitButton('Login', [
                        'class' => 'btn btn-primary'
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>

                <p class="text-center mt-3 mb-0">
                    Belum punya akun?
                    <?= Html::a(
                        'Daftar',
                        Url::to(['/user/register']),
                        ['class' => 'fw-semibold']
                    ) ?>
                </p>

            </div>
        </div>

    </div>
</div>
