<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Riwayat Pesanan';
?>

<div class="container mt-4">

    <h3 class="fw-bold mb-4">📄 Riwayat Pesanan Anda</h3>

    <a href="<?= Url::to(['/user/dashboard']) ?>"
       class="btn btn-secondary btn-sm mb-3">
       ⬅ Kembali ke Dashboard
    </a>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (empty($orders)): ?>
                <p class="text-muted">Belum ada riwayat pemesanan.</p>
            <?php else: ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Nama ART</th>
                            <th>Tanggal</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Dipesan Pada</th>
                        </tr>
                    </thead>
                    <tbody>

                <?php foreach ($orders as $row): ?>
                        <?php
                            $status = strtolower($row['status'] ?? '');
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

                    <tr>
                        <td><?= Html::encode($row['artist_name']) ?></td>
                        <td><?= Html::encode($row['tanggal_pesan']) ?></td>
                        <td><?= $row['durasi_hari'] ?> hari</td>

                        <td>
                            <span class="badge <?= $badge ?>">
                                <?= ucfirst($status) ?>
                            </span>
                        </td>

                        <td><?= Html::encode($row['created_at']) ?></td>
                    </tr>

                <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

            <?php endif; ?>

        </div>
    </div>
</div>
