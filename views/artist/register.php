<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="container mt-5" style="max-width:600px">

    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="text-center mb-4">Register ART</h4>

            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'name')->textInput(['placeholder'=>'Nama lengkap']) ?>

            <?= $form->field($model, 'username')->textInput(['placeholder'=>'Username']) ?>

            <?= $form->field($model, 'password')->passwordInput(['placeholder'=>'Password']) ?>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'usia')->input('number') ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'pengalaman')->input('number') ?>
                </div>
            </div>

            <?= $form->field($model, 'keterampilan')->input('number') ?>

            <?= $form->field($model, 'gaji')->input('number') ?>

            <?= $form->field($model, 'wilayah_id')->dropDownList($wilayah, [
                'prompt'=>'Pilih Wilayah',
                'id'=>'wilayah'
            ]) ?>

            <?= $form->field($model, 'kecamatan_id')->dropDownList([], [
                'prompt'=>'Pilih Kecamatan',
                'id'=>'kecamatan'
            ]) ?>

            <div class="d-grid mt-3">
                <button class="btn btn-primary">Daftar</button>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>

</div>

<script>
document.getElementById('wilayah').addEventListener('change', function () {
    const wilayahId = this.value;
    const kec = document.getElementById('kecamatan');

    if (!wilayahId) {
        kec.innerHTML = '<option value="">Pilih Kecamatan</option>';
        return;
    }

    kec.innerHTML = '<option>Loading...</option>';

    fetch('/art_booking_yii2/web/index.php?r=artist/get-kecamatan&wilayah_id=' + wilayahId)
    .then(res => res.json())
    .then(data => {
        kec.innerHTML = '<option value="">Pilih Kecamatan</option>';

        data.forEach(item => {
            kec.innerHTML += `<option value="${item.id}">${item.nama_kecamatan}</option>`;
        });
    })
    .catch(() => {
        kec.innerHTML = '<option>Error load data</option>';
    });
});
</script>