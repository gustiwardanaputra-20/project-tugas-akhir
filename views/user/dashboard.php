<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body { background:#f3f6fd; font-family: "Segoe UI", sans-serif; }
    .sidebar { width:240px; height:100vh; position:fixed; background:#0d6efd; color:white; padding:28px 16px; }
    .sidebar .menu a { display:flex; gap:10px; align-items:center; padding:10px 14px; color: #eaf1ff; text-decoration:none; border-radius:8px; }
    .sidebar .menu a:hover, .sidebar .menu .active { background: rgba(255,255,255,0.12); }
    .content { margin-left:260px; padding:30px; }
    .stat-card { background:#fff; border-radius:14px; padding:22px; text-align:center; border:1px solid #f1f1f1; transition:.2s; }
    .stat-card:hover { transform:translateY(-6px); box-shadow:0 12px 24px rgba(0,0,0,0.06); }
    .stat-number { font-size:36px; font-weight:700; margin-top:6px; }
</style>

<div class="sidebar">
    <div class="mb-4 text-center">
        <h5 class="mb-0">
            <i class="bi bi-person-circle"></i> <?= Html::encode($nama) ?>
        </h5>
    </div>

    <div class="menu">
    <a href="<?= Url::to(['/user/dashboard']) ?>" class="active">
        <i class="bi bi-house"></i> Dashboard
    </a>

    <a href="<?= Url::to(['/orders/pesan-art']) ?>">
        <i class="bi bi-card-list"></i> Pesan ART
    </a>

    <a href="<?= Url::to(['/orders/riwayat']) ?>">
        <i class="bi bi-journal-text"></i> Riwayat Pemesanan
    </a>

    <a href="<?= Url::to(['/orders/status']) ?>">
        <i class="bi bi-info-circle"></i> Status Pesanan
    </a>

    <?= Html::a(
        '<i class="bi bi-box-arrow-right"></i> Logout',
        ['/site/logout'],
        [
            'data-method' => 'post',
            'style' => 'color:#ffd6d6; display:flex; gap:10px; align-items:center; padding:10px 14px;'
        ]
    ) ?>
</div>


</div>

<div class="content">
    <h2 class="mb-1">Selamat Datang, <?= Html::encode($nama) ?> 👋</h2>
    <p class="text-muted mb-4">Kelola pemesanan ART harian Anda.</p>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="text-muted">Total Pesanan</div>
                <div class="stat-number text-primary"><?= $total ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="text-muted">Pesanan Diterima</div>
                <div class="stat-number text-success"><?= $diterima ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="text-muted">Pesanan Ditolak</div>
                <div class="stat-number text-danger"><?= $ditolak ?></div>
            </div>
        </div>
    </div>
</div>
