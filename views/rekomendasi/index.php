<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Hasil Rekomendasi ART';
?>

<div class="container mt-4">

    <div class="card mb-4">
        <div class="card-body bg-primary text-white text-center">
            <h3>📊 Hasil Rekomendasi ART Harian</h3>
            <p>
                Wilayah: <?= ucfirst($wilayahUser) ?> —
                Kecamatan: <?= ucfirst($kecamatanUser) ?>
            </p>
        </div>
    </div>

    <a href="<?= Url::to(['site/index']) ?>" class="btn btn-secondary mb-3">
        ⬅ Kembali
    </a>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-primary">
        <tr>
            <th>Peringkat</th>
            <th>Nama</th>
            <th>Gaji</th>
            <th>Pengalaman</th>
            <th>Usia</th>
            <th>Keterampilan</th>
            <th>Nilai Lokasi</th>
            <th>Skor SAW</th>
            <th>Aksi</th>
        </tr>
        </thead>

        <tbody>
        <?php $no = 1; foreach ($artists as $a): ?>
            <tr <?= $no === 1 ? 'class="table-info fw-bold"' : '' ?>>
                <td><?= $no++ ?></td>
                <td><?= Html::encode($a['name']) ?></td>
                <td>Rp <?= number_format($a['gaji'], 0, ',', '.') ?></td>
                <td><?= $a['pengalaman'] ?> th</td>
                <td><?= $a['usia'] ?></td>
                <td><?= $a['keterampilan'] ?></td>
                <td><?= $a['lokasi'] ?>/3</td>
                <td><?= $a['score'] ?></td>
                <td>
                    <a href="<?= Url::to(['pesan/index', 'id' => $a['id']]) ?>" class="btn btn-sm btn-success">
                        Pesan
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</div>
