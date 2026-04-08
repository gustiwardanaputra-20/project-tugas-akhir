<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Pesanan Masuk';
?>
    <a href="<?= Url::to(['/artist/dashboard']) ?>" class="btn btn-secondary btn-sm mb-2">
        ⬅ Kembali ke Dashboard
    </a>
<div class="container mt-4">

    <h3 class="mb-3">Pesanan Masuk</h3>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>Nama Pemesan</th>
                <th>Tanggal</th>
                <th>Durasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php if (empty($orders)): ?>
        <tr>
            <td colspan="5" class="text-center text-muted">
            Belum ada pesanan masuk
            </td>
        </tr>
        <?php else: ?>

    <?php foreach ($orders as $o): ?>

        <?php
        // HARUS DI DALAM FOREACH
        $status = strtolower($o['status'] ?? '');

        $badge = 'bg-secondary';

        if ($status === 'pending') {
            $badge = 'bg-warning text-dark';
        } elseif ($status === 'diterima') {
            $badge = 'bg-success';
        } elseif ($status === 'ditolak') {
            $badge = 'bg-danger';
        }
        ?>

        <tr class="text-center">
            <td><?= $o['nama_user'] ?></td>
            <td><?= $o['tanggal_pesan'] ?></td>
            <td><?= $o['durasi_hari'] ?> hari</td>

            <td>
                <span class="badge <?= $badge ?>">
                    <?= ucfirst($status) ?>
                </span>
            </td>

            <td>
                <a href="<?= \yii\helpers\Url::to(['terima', 'id' => $o['id']]) ?>"
                   class="btn btn-success btn-sm">
                   Terima
                </a>

                <a href="<?= \yii\helpers\Url::to(['tolak', 'id' => $o['id']]) ?>"
                   class="btn btn-danger btn-sm">
                   Tolak
                </a>
            </td>
        </tr>

        <?php endforeach; ?>

        <?php endif; ?>

        </tbody>
    </table>

</div>