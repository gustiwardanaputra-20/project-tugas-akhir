<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Status Pesanan';
?>
<div class="container mt-4">

    <a href="<?= Url::to(['/user/dashboard']) ?>" class="btn btn-secondary btn-sm mb-3">
        ⬅ Kembali ke Dashboard
    </a>

    <div class="card shadow-sm p-4">
        <h3 class="mb-2">Status Pesanan Anda</h3>
        <p class="text-muted">Berikut daftar status pesanan ART Anda.</p>

        <table class="table table-bordered table-striped">
            <thead class="table-dark text-center">
                <tr>
                    <th>Nama ART</th>
                    <th>Tanggal</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Waktu Pesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        Belum ada pesanan dibuat.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>

                    <?php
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

                <tr 
                        class="text-center align-middle">
                        <td><?= Html::encode($o['art_nama']) ?></td>
                        <td><?= $o['tanggal_pesan'] ?></td>
                        <td><?= $o['durasi_hari'] ?> hari</td>

                        <td>
                            <span class="badge <?= $badge ?>">
                                <?= ucfirst($status) ?>
                            </span>
                        </td>

                        <td><?= $o['created_at'] ?></td>

                        <td>

                    <?php if ($status === 'diterima'): ?>
                    <?= Html::a(
                        'Selesai',
                        ['selesai', 'id' => $o['id']],
                        [
                            'class' => 'btn btn-success btn-sm',
                            'data-confirm' => 'Tandai pesanan ini sebagai selesai?',
                            'data-method' => 'post',
                        ]
                    ) ?>

                        <?php elseif ($status === 'selesai'): ?>
                            <span class="text-muted">✔ Selesai</span>

                        <?php else: ?>
                            -
                        <?php endif ?>

                     </td>
                </tr>
                <?php endforeach ?>
                <?php endif ?>
            
             </tbody>
        </table>
    </div>
</div>

