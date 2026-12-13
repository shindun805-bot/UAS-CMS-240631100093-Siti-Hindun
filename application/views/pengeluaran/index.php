<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pengeluaran Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/tema.css') ?>" rel="stylesheet">
    <style>html { scroll-behavior: smooth; }</style>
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

<div class="container pb-4">
    <h3 class="mb-3" style="color:#800020">Data Pengeluaran Mahasiswa</h3>
    <a href="<?= site_url('pengeluaran/tambah') ?>" class="btn btn-primary mb-3">+ Tambah</a>
    <a href="<?= site_url('pengeluaran/rekap') ?>" class="btn btn-outline-secondary mb-3">Rekap per Kategori</a>

    <?php if ($this->session->flashdata('pesan')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('pesan') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive" id="tabel-data">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($pengeluaran)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada data pengeluaran.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($pengeluaran as $p): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $p->tanggal ?></td>
                    <td><?= htmlspecialchars($p->kategori) ?></td>
                    <td><?= htmlspecialchars($p->keterangan) ?></td>
                    <td>Rp <?= number_format($p->jumlah, 0, ',', '.') ?></td>
                    <td class="text-nowrap">
                        <a href="<?= site_url('pengeluaran/edit/'.$p->id) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?= site_url('pengeluaran/hapus/'.$p->id) ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
            <tfoot>
                <tr id="total-data">
                    <th colspan="4" class="text-end">Total</th>
                    <th colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php $this->load->view('pengeluaran/footer'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>