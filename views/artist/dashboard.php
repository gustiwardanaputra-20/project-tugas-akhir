<?php
use yii\helpers\Url;
?>

<style>
html, body {
    height: 100%;
    margin: 0;
}

.wrapper {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    background: #1e63d5;
    color: white;
    padding: 20px;
    position: fixed;
    height: 100vh;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    margin-bottom: 15px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.1);
    padding-left: 8px;
    border-radius: 5px;
}

/* CONTENT */
.content {
    margin-left: 250px;
    flex-grow: 1;
    background: #f4f6f9;
    padding: 30px;
}

.card-custom {
    border-radius: 10px;
}
</style>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h5 class="mb-4">👩‍🔧 Dashboard ART</h5>

        <a href="<?= Url::to(['artist/dashboard']) ?>">🏠 Dashboard</a>
        <a href="<?= Url::to(['artist/pesanan-masuk']) ?>">📥 Pesanan Masuk</a>
        <a href="<?= Url::to(['artist/riwayat']) ?>">📜 Riwayat</a>

        <div style="margin-top:40px;">
            <a href="<?= Url::to(['artist/logout']) ?>">🚪 Logout</a>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="content">

        <h3>Selamat Datang, <?= $artist->name ?> 👋</h3>
        <p class="text-muted">Kelola pekerjaan ART Anda</p>

        <div class="card shadow-sm mt-4 p-4 card-custom">

            <h5 class="mb-3">Informasi Anda</h5>

            <p><b>Wilayah:</b> 
                <?= $artist->wilayah ? $artist->wilayah->nama_wilayah : '-' ?>
            </p>

            <p><b>Kecamatan:</b> 
                <?= $artist->kecamatan ? $artist->kecamatan->nama_kecamatan : '-' ?>
            </p>

            <p><b>Gaji per Hari:</b> 
                Rp <?= number_format($artist->gaji,0,',','.') ?>
            </p>

            <p><b>Pengalaman:</b> <?= $artist->pengalaman ?> tahun</p>

            <p><b>Usia:</b> <?= $artist->usia ?> tahun</p>

            <p><b>Keterampilan:</b> <?= $artist->keterampilan ?></p>

        </div>

    </div>

</div>