<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Wilayah;
use app\models\Kecamatan;

$this->title = 'Hasil Rekomendasi ART';
?>

<div class="container mt-4">

    <div class="text-center mb-4">
        <h3>📊 Hasil Rekomendasi ART Harian</h3>
        <p class="text-muted">
            Wilayah: <strong><?= $wilayah ?></strong> —
            Kecamatan: <strong><?= $kecamatan ?></strong>
        </p>
    </div>

    <div class="mb-3">
        <a href="<?= Url::to(['/orders/pesan-art']) ?>" class="btn btn-secondary">
            ⬅ Kembali
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Nama</th>
                    <th>Usia</th>
                    <th>Pengalaman</th>
                    <th>Keterampilan</th>
                    <th>Gaji</th>
                    <th>Nilai Lokasi</th>
                    <th>Skor SAW</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($artists as $art): ?>
                    <tr>
                        <td><?= $art['name'] ?></td>
                        <td><?= $art['usia'] ?></td>
                        <td><?= $art['pengalaman'] ?></td>
                        <td><?= $art['keterampilan'] ?></td>
                        <td><?= $art['gaji'] ?></td>
                        <td><?= $art['lokasi'] == 3 ? 'Sangat Dekat' : ($art['lokasi'] == 2 ? 'Dekat' : 'Jauh') ?></td>
                        <td><?= $art['score'] ?></td>
                        <td><a href="<?= \yii\helpers\Url::to(['/orders/create', 'id' => $art['id']]) ?>"
                        class="btn btn-success btn-sm"> Pesan </a></td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
