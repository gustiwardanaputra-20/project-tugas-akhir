<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Pesan ART';
?>

<div class="container mt-4">

    <div class="card shadow-sm p-4 mb-4">
        <h4 class="mb-3">Pilih Wilayah</h4>

        <!-- FIX FORM -->
        <form method="get" action="/art_booking_yii2/web/index.php">
            <input type="hidden" name="r" value="orders/pesan-art">

            <!-- WILAYAH -->
            <div class="mb-3">
                <label class="form-label">Wilayah</label>
                <?= Html::dropDownList(
                    'wilayah',
                    $wilayah,
                    $wilayahList,
                    [
                        'class' => 'form-select',
                        'prompt' => '-- Pilih Wilayah --',
                        'id' => 'wilayah'
                    ]
                ) ?>
            </div>

            <!-- KECAMATAN -->
            <div class="mb-3">
                <label class="form-label">Kecamatan</label>
                <?= Html::dropDownList(
                    'kecamatan',
                    $kecamatan,
                    $kecamatanList,
                    [
                        'class' => 'form-select',
                        'prompt' => '-- Pilih Kecamatan --',
                        'id' => 'kecamatan'
                    ]
                ) ?>
            </div>

            <button class="btn btn-primary">Tampilkan ART</button>
        </form>
    </div>

    <?php if ($wilayah && $kecamatan): ?>

        <div class="card shadow-sm p-4">
            <h5 class="mb-3">ART di Wilayah Anda</h5>

            <?php if (empty($artists)): ?>
                <p class="text-muted">Tidak ada ART di wilayah ini.</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($artists as $art): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5><?= Html::encode($art->name) ?></h5>
                                    <p>Usia: <?= $art->usia ?> tahun</p>
                                    <p>Pengalaman: <?= $art->pengalaman ?> th</p>
                                    <p><strong>Gaji:</strong> Rp <?= number_format($art->gaji, 0, ',', '.') ?></p>

                                    <a href="<?= Url::to(['/orders/create', 'id' => $art->id]) ?>"
                                       class="btn btn-success w-100">
                                        Pesan ART
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
        <div class="text-center mt-3"> 
            <a href="<?= Url::to(['/orders/saw','wilayah' => $wilayah,'kecamatan' => $kecamatan]) ?>" 
            class="btn btn-warning px-4"> Gunakan Rekomendasi SAW </a> 
        </div>

    <?php endif; ?>

</div>

<!-- AJAX KECAMATAN -->
<script>
document.getElementById('wilayah').addEventListener('change', function() {
    let wilayahId = this.value;
    let kecamatan = document.getElementById('kecamatan');

    kecamatan.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

    if (wilayahId) {
        fetch('/art_booking_yii2/web/index.php?r=orders/get-kecamatan&wilayah_id='+wilayahId)
            .then(res => res.json())
            .then(data => {
                data.forEach(item => {
                    let opt = document.createElement('option');
                    opt.value = item.id;
                    opt.text  = item.nama;
                    kecamatan.appendChild(opt);
                });
            });
    }
});
</script>