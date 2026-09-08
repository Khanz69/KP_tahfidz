<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $import_stats = $import_stats ?? [];
    $log_imports = $log_imports ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0">
        <i class="bi bi-upload me-2"></i>
        Import Data Excel
    </h2>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-0 bg-primary text-white h-100">
            <div class="card-body">
                <div class="text-white-50 small">Total Import</div>
                <div class="fs-3 fw-bold"><?= (int) ($import_stats['total_import'] ?? 0) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 bg-success text-white h-100">
            <div class="card-body">
                <div class="text-white-50 small">Total Data Diimpor</div>
                <div class="fs-3 fw-bold"><?= (int) ($import_stats['total_data_imported'] ?? 0) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 bg-info text-white h-100">
            <div class="card-body">
                <div class="text-white-50 small">Terakhir Import</div>
                <div class="fs-5 fw-bold">
                    <?php if (!empty($import_stats['terakhir_import'])): ?>
                        <?= date('d M Y H:i', strtotime($import_stats['terakhir_import'])) ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-file-earmark-excel me-2"></i>
                    Upload File Excel
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('/import/process') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="tipe_import" class="form-label">Tipe Import</label>
                        <select name="tipe_import" id="tipe_import" class="form-select" required>
                            <option value="all">Semua Data (Santri + Hafalan + Laporan)</option>
                            <option value="santri">Data Santri</option>
                            <option value="hafalan">Data Hafalan</option>
                            <option value="laporan">Data Laporan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="file_excel" class="form-label">File Excel (.xlsx / .xls)</label>
                        <input type="file" name="file_excel" id="file_excel" class="form-control" accept=".xlsx,.xls" required>
                        <div class="form-text">Maksimal 10 MB.</div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i>
                        Import Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-info-circle me-2"></i>
                    Format File Excel
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    File harus berisi sheet sesuai nama berikut (header di baris pertama):
                </p>

                <p class="small text-muted mb-3">
                    Sesuai format export <code>tahfidz_all_data_*.xlsx</code>.
                </p>

                <div class="mb-3">
                    <h6 class="fw-bold">1. Sheet <code>Data Santri</code></h6>
                    <p class="mb-1 small text-muted">Kolom yang dipakai:</p>
                    <code>Nama Santri, Kelas, Kamar, Tingkat</code>
                    <div class="form-text">
                        Contoh Tingkat: <code>Angkatan 2024</code>. Kolom statistik (Total Hafalan, Progress, Nilai, dll) diabaikan. Santri yang sudah ada dilewati.
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold">2. Sheet <code>Laporan Mingguan</code> (alias <code>Data Hafalan</code>)</h6>
                    <p class="mb-1 small text-muted">Kolom:</p>
                    <code>Nama Santri, Kamar, Kelas, Juz, Halaman, Surat, Ayat, Tanggal Setor, Status, Keterangan</code>
                    <div class="form-text">Status: <code>lulus</code> / <code>tidak_lulus</code>. Nama santri harus sudah ada di database.</div>
                </div>

                <div class="mb-0">
                    <h6 class="fw-bold">3. Sheet <code>Laporan Bulanan</code> (alias <code>Data Laporan</code>)</h6>
                    <p class="mb-1 small text-muted">Kolom:</p>
                    <code>Nama Santri, Kamar, Kelas, Juz, Surat Awal, Ayat Awal, Surat Akhir, Ayat Akhir, Jumlah Baris, Status Hafalan, Jenis Laporan, Tanggal Laporan, Tanggal Setor</code>
                    <div class="form-text">Yang disimpan: Nama Santri, Jenis Laporan, Tanggal Laporan. Jenis: <code>mingguan</code>, <code>bulanan</code>, atau <code>semesteran</code>.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="m-0 font-weight-bold text-primary">
            <i class="bi bi-clock-history me-2"></i>
            Riwayat Import
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th>File Sumber</th>
                        <th>Jumlah Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($log_imports)): ?>
                        <?php foreach ($log_imports as $log): ?>
                            <tr>
                                <td><?= date('d M Y H:i', strtotime($log['tanggal_import'])) ?></td>
                                <td>
                                    <?= esc($log['nama'] ?? $log['username'] ?? '-') ?>
                                    <?php if (!empty($log['role'])): ?>
                                        <span class="badge bg-secondary"><?= esc($log['role']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($log['sumber_file'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-primary"><?= (int) $log['jumlah_data'] ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada riwayat import.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
