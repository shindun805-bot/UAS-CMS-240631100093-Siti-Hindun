<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap per Kategori</title>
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

<div class="container pb-4">
    <h3 class="mb-3" style="color:#800020">Rekap Pengeluaran per Kategori</h3>
    <a href="<?= site_url('pengeluaran') ?>" class="btn btn-outline-secondary mb-3">&larr; Kembali ke Data</a>

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total</th>
                    <th style="width:30%">Persentase</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($rekap)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data untuk direkap.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($rekap as $r):
                    $persen = $total > 0 ? round($r->total / $total * 100) : 0; ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r->kategori) ?></td>
                    <td><?= $r->jumlah_transaksi ?></td>
                    <td>Rp <?= number_format($r->total, 0, ',', '.') ?></td>
                    <td>
                        <div class="progress" style="height:22px">
                            <div class="progress-bar" style="width:<?= $persen ?>%; background:#800020">
                                <?= $persen ?>%
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total Keseluruhan</th>
                    <th colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php $this->load->view('pengeluaran/footer'); ?>

</body>
</html>