<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($row) ? 'Edit' : 'Tambah' ?> Pengeluaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tema.css') ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-md navbar-tema mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url() ?>">PengeluaranKu</a>
        <div class="navbar-nav ms-auto flex-row gap-3">
            <a class="nav-link" href="<?= site_url() ?>">Beranda</a>
            <a class="nav-link" href="<?= site_url('pengeluaran') ?>">Data</a>
            <a class="nav-link" href="<?= site_url('pengeluaran/rekap') ?>">Rekap</a>
        </div>
    </div>
</nav>

<div class="container pb-4" style="max-width:600px">
    <h3 class="mb-3" style="color:#800020"><?= isset($row) ? 'Edit' : 'Tambah' ?> Pengeluaran</h3>

    <?php if (validation_errors()): ?>
        <div class="alert alert-danger"><?= validation_errors('<div>', '</div>') ?></div>
    <?php endif; ?>

    <div class="card card-form">
        <div class="card-body p-4">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                           value="<?= set_value('tanggal', isset($row) ? $row->tanggal : date('Y-m-d')) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <?php
                        $kat_terpilih = set_value('kategori', isset($row) ? $row->kategori : '');
                        foreach (['Makan', 'Transport', 'Kuliah', 'Hiburan', 'Lainnya'] as $k): ?>
                            <option <?= ($kat_terpilih == $k) ? 'selected' : '' ?>><?= $k ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control"
                           value="<?= set_value('keterangan', isset($row) ? $row->keterangan : '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah (Rp)</label>
                    <input type="number" name="jumlah" class="form-control"
                           value="<?= set_value('jumlah', isset($row) ? $row->jumlah : '') ?>">
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('pengeluaran') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('pengeluaran/footer'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>