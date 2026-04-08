<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Riwayat Pesanan ART';
?>

<div class="container mt-4">

    <a href="<?= Url::to(['/artist/dashboard']) ?>" class="btn btn-secondary btn-sm mb-3">
        ⬅ Kembali ke Dashboard
    </a>

    <div class="card shadow-sm p-4">

        <h3 class="mb-2">Riwayat Pesanan</h3>
        <p class="text-muted">Daftar pesanan yang sudah diproses</p>

        <table class="table table-bordered table-striped text-center">

            <thead class="table-dark">
                <tr>
                    <th>Nama Pemesan</th>
                    <th>Tanggal</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Waktu Pesan</th>
                    <th>Hubungi</th>
                </tr>
            </thead>

        <tbody>

            <?php if (empty($orders)): ?>
            <tr>
                <td colspan="5" class="text-center text-muted">
                Belum ada riwayat pesanan
                </td>
            </tr>
            <?php else: ?>

            <?php foreach ($orders as $o): ?>

            <?php
            // 🔥 WAJIB DI DALAM FOREACH
            $status = strtolower($o['status'] ?? '');

            $badge = 'bg-secondary';

            if ($status === 'pending') {
                $badge = 'bg-warning text-dark';
            } elseif ($status === 'diterima') {
                $badge = 'bg-success';
            } elseif ($status === 'ditolak') {
                $badge = 'bg-danger';
            } elseif ($status === 'selesai') {
                $badge = 'bg-primary';
            }
            ?>

            <tr class="text-center">
            <td><?= $o['nama_user'] ?></td>

            <td><?= date('d M Y', strtotime($o['tanggal_pesan'])) ?></td>

            <td><?= $o['durasi_hari'] ?> hari</td>

            <td>
                <span class="badge <?= $badge ?>">
                    <?= ucfirst($status) ?>
                </span>
            </td>

            <td>
                <?= date('d M Y H:i', strtotime($o['created_at'])) ?>
            </td>
            <td>
                <?php
                $status = strtolower($o['status'] ?? '');

                if ($status === 'diterima'):
                    $no = preg_replace('/^0/', '62', $o['nomor_telepon']);
                    $pesan = urlencode("Halo {$o['nama_user']}, saya ART terkait pesanan Anda.");
                    $link = "https://wa.me/$no?text=$pesan";
                ?>

                    <a href="<?= $link ?>" target="_blank" class="btn btn-success btn-sm">
                        💬 WhatsApp
                    </a>

                <?php else: ?>

                    <span class="text-muted">Tidak tersedia</span>

                <?php endif; ?>
            </td>
            </tr>

            <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

        </table>

    </div>

</div>