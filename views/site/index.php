<?php
use yii\helpers\Url;

$this->title = 'ART Harian - Cari ART Harian Dengan Mudah';
?>

<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f8f9fa;
}
.hero {
    background: #0d6efd;
    color: white;
    padding: 90px 20px;
    text-align: center;
}
.hero .btn {
    min-width: 180px;
}
.info-card {
    border-radius: 10px;
    background: #fff;
    padding: 25px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    transition: 0.2s;
}
.info-card:hover {
    transform: translateY(-5px);
}
</style>

<!-- ================= HERO SECTION ================= -->
<div class="hero">
    <h1 class="fw-bold mb-3">Temukan ART Harian Dengan Mudah</h1>
    <p class="fs-5 mb-5">
        Sistem rekomendasi berbasis Metode SAW untuk hasil yang lebih akurat
    </p>

    <div class="container">
        <div class="row justify-content-center g-4">

            <!-- USER CARD -->
            <div class="col-md-4">
                <div class="bg-white text-dark p-4 rounded-4 shadow">
                    <h4 class="fw-bold mb-3">User</h4>
                    <p class="text-muted small mb-4">
                        Masuk atau daftar untuk mencari ART harian
                    </p>

                    <a href="<?= \yii\helpers\Url::to(['user/login']) ?>"
                       class="btn btn-primary w-100 mb-2">
                        Login User
                    </a>

                    <a href="<?= \yii\helpers\Url::to(['user/register']) ?>"
                       class="btn btn-outline-primary w-100">
                        Register User
                    </a>
                </div>
            </div>

            <!-- ART CARD -->
            <div class="col-md-4">
                <div class="bg-white text-dark p-4 rounded-4 shadow">
                    <h4 class="fw-bold mb-3">ART</h4>
                    <p class="text-muted small mb-4">
                        Masuk atau daftar sebagai ART harian
                    </p>

                    <a href="<?= \yii\helpers\Url::to(['artist/login']) ?>"
                       class="btn btn-warning w-100 mb-2">
                        Login ART
                    </a>

                    <a href="<?= \yii\helpers\Url::to(['artist/register']) ?>"
                       class="btn btn-outline-warning w-100">
                        Register ART
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ================= FITUR ================= -->
<div class="container text-center mt-5">
    <h2 class="fw-bold mb-4">Mengapa Memilih Kami?</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="info-card">
                <h5 class="fw-bold mb-2">Rekomendasi Akurat</h5>
                <p>
                    Metode SAW menghitung kecocokan ART berdasarkan
                    gaji, pengalaman, keterampilan, usia, dan lokasi.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <h5 class="fw-bold mb-2">Data ART Lengkap</h5>
                <p>
                    Profil ART dilengkapi kecamatan,
                    rating, pengalaman, dan kontak WhatsApp.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <h5 class="fw-bold mb-2">Pemesanan Mudah</h5>
                <p>
                    Proses pemesanan cepat dan langsung
                    terhubung dengan ART pilihan.
                </p>
            </div>
        </div>

    </div>
</div>
