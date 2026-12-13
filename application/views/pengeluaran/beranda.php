<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catatan Pengeluaran Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tema.css') ?>?v=2" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-md navbar-tema">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url() ?>">PengeluaranKu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto gap-md-3">
                <li class="nav-item"><a class="nav-link" href="<?= site_url() ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('pengeluaran') ?>">Data</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('pengeluaran/rekap') ?>">Rekap</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="kicker">UAS Pemrograman CMS</div>
                <h1>Uang jajan habis ke mana? Catat, biar tahu.</h1>
                <p class="mb-4">Aplikasi sederhana untuk mencatat pengeluaran harian mahasiswa</p>
                <a href="<?= site_url('pengeluaran/tambah') ?>" class="btn btn-pink btn-lg me-2">Catat pengeluaran</a>
                <a href="<?= site_url('pengeluaran') ?>" class="btn btn-outline-light btn-lg">Lihat data</a>
            </div>
            <div class="col-lg-5">
                <div class="panel-angka">
                    <div class="item">
                        <div class="label">Jumlah catatan</div>
                        <div class="angka"><?= $jumlah ?></div>
                    </div>
                    <div class="item">
                        <div class="label">Total pengeluaran</div>
                        <div class="angka">Rp <?= number_format($total, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container my-5">
    <h4 class="judul-bagian mb-4">Cara memakainya</h4>
    <div class="row g-4">
        <div class="col-md-4">
            <a class="langkah" href="<?= site_url('pengeluaran/tambah') ?>">
                <span class="no">01</span>
                <h5>Catat</h5>
                <p>Isi tanggal, kategori, keterangan, dan nominal setiap kali mengeluarkan uang.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a class="langkah" href="<?= site_url('pengeluaran') ?>#tabel-data">
                <span class="no">02</span>
                <h5>Periksa dan rapikan</h5>
                <p>Salah input? Ubah atau hapus data langsung dari tabel.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a class="langkah" href="<?= site_url('pengeluaran/rekap') ?>">
                <span class="no">03</span>
                <h5>Lihat rekap</h5>
                <p>Cek total pengeluaran per kategori untuk tahu pos mana yang paling boros.</p>
            </a>
        </div>
    </div>
</div>

<?php $this->load->view('pengeluaran/footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>