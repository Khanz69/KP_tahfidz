<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $santri_data = $santri_data ?? [];
    $hafalan_data = $hafalan_data ?? [];
    $laporan_data = $laporan_data ?? [];
    $exportBaseUrl = base_url('/dashboard/export/download');
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-download me-2"></i>
                    Export Data Sistem Monitoring Tahfidz
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Pilih data yang ingin diekspor dan format file yang diinginkan.
                </p>

                <div class="row">
                    <!-- Data Santri -->
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-people text-primary fs-1 mb-3"></i>
                                <h5 class="card-title">Data Santri</h5>
                                <p class="card-text text-muted">
                                    <?= count($santri_data) ?> santri terdaftar
                                </p>
                                <div class="btn-group" role="group">
                                    <a href="<?= $exportBaseUrl ?>/santri/csv" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>CSV
                                    </a>
                                    <a href="<?= $exportBaseUrl ?>/santri/excel" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-file-earmark-excel me-1"></i>Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan Mingguan -->
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-book-half text-success fs-1 mb-3"></i>
                                <h5 class="card-title">Laporan Mingguan</h5>
                                <p class="card-text text-muted">
                                    <?= count($hafalan_data) ?> record hafalan
                                </p>
                                <div class="btn-group" role="group">
                                    <a href="<?= $exportBaseUrl ?>/hafalan/csv" class="btn btn-outline-success btn-sm">
                                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>CSV
                                    </a>
                                    <a href="<?= $exportBaseUrl ?>/hafalan/excel" class="btn btn-outline-success btn-sm">
                                        <i class="bi bi-file-earmark-excel me-1"></i>Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Laporan -->
                    <div class="col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-file-earmark-text text-info fs-1 mb-3"></i>
                                <h5 class="card-title">Laporan Bulanan</h5>
                                <p class="card-text text-muted">
                                    <?= count($laporan_data) ?> laporan tersedia
                                </p>
                                <div class="btn-group" role="group">
                                    <a href="<?= $exportBaseUrl ?>/laporan/csv" class="btn btn-outline-info btn-sm">
                                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>CSV
                                    </a>
                                    <a href="<?= $exportBaseUrl ?>/laporan/excel" class="btn btn-outline-info btn-sm">
                                        <i class="bi bi-file-earmark-excel me-1"></i>Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Export All Data -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <i class="bi bi-archive text-warning fs-1 mb-3"></i>
                                <h5 class="card-title text-warning">Export Semua Data</h5>
                                <p class="card-text text-muted">
                                    Ekspor semua data dalam satu file
                                </p>
                                <div class="btn-group" role="group">
                                    <a href="<?= $exportBaseUrl ?>/all/excel" class="btn btn-warning">
                                        <i class="bi bi-file-earmark-excel me-2"></i>Export Semua Data (Excel)
                                    </a>
                                    <a href="<?= $exportBaseUrl ?>/all/csv" class="btn btn-outline-warning">
                                        <i class="bi bi-file-earmark-spreadsheet me-2"></i>Export Semua Data (CSV)
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Preview -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="bi bi-eye me-2"></i>
                                    Preview Data
                                </h6>
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs" id="previewTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="santri-tab" data-bs-toggle="tab" data-bs-target="#santri-preview" type="button" role="tab">
                                            Data Santri
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="hafalan-tab" data-bs-toggle="tab" data-bs-target="#hafalan-preview" type="button" role="tab">
                                            Laporan Mingguan
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="laporan-tab" data-bs-toggle="tab" data-bs-target="#laporan-preview" type="button" role="tab">
                                            Laporan Bulanan
                                        </button>
                                    </li>
                                </ul>
                                <div class="tab-content mt-3" id="previewTabsContent">
                                    <div class="tab-pane fade show active" id="santri-preview" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Nama Santri</th>
                                                        <th>Kamar</th>
                                                        <th>Kelas</th>
                                                        <th>Angkatan</th>
                                                        <th>Tanggal Masuk</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach (array_slice($santri_data, 0, 5) as $santri): ?>
                                                        <tr>
                                                            <td><?= $santri['santri_id'] ?></td>
                                                            <td><?= esc($santri['nama_santri']) ?></td>
                                                            <td><?= esc($santri['kamar']) ?></td>
                                                            <td><?= esc($santri['kelas']) ?></td>
                                                            <td><?= $santri['angkatan'] ?></td>
                                                            <td><?= $santri['tanggal_masuk'] ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                            <?php if (count($santri_data) > 5): ?>
                                                <p class="text-muted text-center">
                                                    <small>Menampilkan 5 dari <?= count($santri_data) ?> data</small>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="hafalan-preview" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Santri</th>
                                                        <th>Juz</th>
                                                        <th>Surat</th>
                                                        <th>Status</th>
                                                        <th>Tanggal Setor</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach (array_slice($hafalan_data, 0, 5) as $hafalan): ?>
                                                        <tr>
                                                            <td><?= $hafalan['hafalan_id'] ?></td>
                                                            <td><?= esc($hafalan['nama_santri']) ?></td>
                                                            <td>Juz <?= $hafalan['juz'] ?></td>
                                                            <td><?= esc($hafalan['surat']) ?></td>
                                                            <td>
                                                                <?php if ($hafalan['status'] == 'lulus'): ?>
                                                                    <span class="badge bg-success">Lulus</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-warning">Tidak Lulus</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?= $hafalan['tanggal_setor'] ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                            <?php if (count($hafalan_data) > 5): ?>
                                                <p class="text-muted text-center">
                                                    <small>Menampilkan 5 dari <?= count($hafalan_data) ?> data</small>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="laporan-preview" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Santri</th>
                                                        <th>Jenis Laporan</th>
                                                        <th>Tanggal Laporan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach (array_slice($laporan_data, 0, 5) as $laporan): ?>
                                                        <tr>
                                                            <td><?= $laporan['laporan_id'] ?></td>
                                                            <td><?= esc($laporan['nama_santri']) ?></td>
                                                            <td>
                                                                <span class="badge bg-info">
                                                                    <?= ucfirst($laporan['jenis_laporan']) ?>
                                                                </span>
                                                            </td>
                                                            <td><?= $laporan['tanggal_laporan'] ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                            <?php if (count($laporan_data) > 5): ?>
                                                <p class="text-muted text-center">
                                                    <small>Menampilkan 5 dari <?= count($laporan_data) ?> data</small>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
