<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var app\models\Orders $model */
/** @var app\models\Artist $artist */

$this->title = 'Pesan ART';
?>

<div class="container mt-4">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Pemesanan ART</h5>
                </div>

                <div class="card-body">

                    <!-- INFO ART -->
                    <div class="alert alert-info">
                        <strong><?= Html::encode($artist->name) ?></strong><br>
                        Usia: <?= $artist->usia ?> tahun<br>
                        Pengalaman: <?= $artist->pengalaman ?> tahun<br>
                        Gaji per hari:
                        <strong>Rp <?= number_format($artist->gaji, 0, ',', '.') ?></strong>
                    </div>

                    <?php $form = ActiveForm::begin(); ?>

                        <?= $form->field($order, 'nama_pelanggan')
                            ->textInput(['placeholder' => 'Nama lengkap'])
                            ->label('Nama Pemesan') ?>

                        <?= $form->field($order, 'alamat')
                            ->textarea(['rows' => 2])
                            ->label('Alamat Lengkap') ?>

                        <?= $form->field($order, 'nomor_telepon')
                            ->textInput(['placeholder' => '08xxxxxxxxxx'])
                            ->label('Nomor Telepon') ?>

                        <?= $form->field($order, 'tanggal_pesan')
                            ->input('date')
                            ->label('Tanggal Mulai') ?>

                        <?= $form->field($order, 'durasi_hari')
                            ->input('number', ['min' => 1])
                            ->label('Durasi (Hari)') ?>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= Yii::$app->request->referrer ?: \yii\helpers\Url::to(['/orders/pesan-art']) ?>"
                               class="btn btn-secondary">
                                ⬅ Kembali
                            </a>

                            <button type="submit" class="btn btn-success px-4">
                                Kirim Pesanan
                            </button>
                        </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>

</div>