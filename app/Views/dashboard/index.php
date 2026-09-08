<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $top_santri_halaman = $top_santri_halaman ?? [];
    $recent_hafalan = $recent_hafalan ?? [];
    $recent_imports = $recent_imports ?? [];
    $santri_stats = $santri_stats ?? [];
    $hafalan_stats = $hafalan_stats ?? [];
    $laporan_stats = $laporan_stats ?? [];
    $notifikasi_hafalan = $notifikasi_hafalan ?? null;
?>

<?php if ($notifikasi_hafalan !== null): ?>
    <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
        <div>
            <strong>Persiapan <?= esc($notifikasi_hafalan['jenis_ujian']) ?>:</strong>
            tersisa <?= $notifikasi_hafalan['sisa_hari'] ?> hari menuju tanggal <?= date('d M Y', strtotime($notifikasi_hafalan['tanggal_ujian'])) ?>.
            Terdapat <strong><?= $notifikasi_hafalan['jumlah_belum_selesai'] ?> hafalan</strong>
            yang belum selesai atau perlu perbaikan.
        </div>
    </div>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">
                            Total Santri
                        </div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?= $santri_stats['total_santri'] ?? 0 ?>
                        </div>
                        <div class="text-xs">
                            <i class="bi bi-people me-1"></i>
                            <?= $santri_stats['total_angkatan'] ?? 0 ?> Angkatan
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-success h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">
                            Hafalan Lulus
                        </div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?= $hafalan_stats['hafalan_lulus'] ?? 0 ?>
                        </div>
                        <div class="text-xs">
                            <i class="bi bi-check-circle me-1"></i>
                            <?= $hafalan_stats['total_hafalan'] > 0 ? round(($hafalan_stats['hafalan_lulus'] / $hafalan_stats['total_hafalan']) * 100, 1) : 0 ?>% Success Rate
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-warning h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">
                            Hafalan Tidak Lulus
                        </div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?= $hafalan_stats['hafalan_tidak_lulus'] ?? 0 ?>
                        </div>
                        <div class="text-xs">
                            <i class="bi bi-x-circle me-1"></i>
                            Perlu Perbaikan
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-x-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card-info h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">
                            Total Laporan
                        </div>
                        <div class="h5 mb-0 font-weight-bold">
                            <?= $laporan_stats['total_laporan'] ?? 0 ?>
                        </div>
                        <div class="text-xs">
                            <i class="bi bi-file-earmark-text me-1"></i>
                            <?= $laporan_stats['laporan_mingguan'] ?? 0 ?> Mingguan
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-file-earmark-text fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-graph-up me-2"></i>
                    Top 10 Santri Berdasarkan Total Halaman
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%">#</th>
                                <th>Nama Santri</th>
                                <th class="text-end">Total Halaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($top_santri_halaman)): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($top_santri_halaman as $santri): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($santri['nama_santri']) ?></td>
                                        <td class="text-end">
                                            <span class="badge bg-success fs-6">
                                                <?= $santri['total_halaman'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Belum ada data
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-pie-chart me-2"></i>
                    Distribusi Laporan
                </h6>
            </div>
            <div class="card-body">
                <canvas id="laporanChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Line Chart Distribution Row -->
<div class="row mb-4">
    <!-- Line Chart: Distribusi Per Juz -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-graph-up me-2"></i>
                    Tren Setoran Per Juz
                </h6>
            </div>
            <div class="card-body">
                <canvas id="juzLineChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <!-- Line Chart: Distribusi Per Rentang Halaman -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-graph-up-arrow me-2"></i>
                    Tren Setoran Per Rentang Halaman
                </h6>
            </div>
            <div class="card-body">
                <canvas id="halamanLineChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>



<!-- Bar Chart: Distribusi Penghafal -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-people-fill me-2"></i>
                    Distribusi Penghafal — Jumlah Santri per Juz
                </h6>
            </div>
            <div class="card-body">
                <canvas id="penghafalBarChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-clock-history me-2"></i>
                    Hafalan Terbaru
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Santri</th>
                                <th>Juz</th>
                                <th>Surat</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_hafalan)): ?>
                                <?php foreach ($recent_hafalan as $hafalan): ?>
                                    <tr>
                                        <td>
                                            <div>
                                                <strong><?= esc($hafalan['nama_santri']) ?></strong>
                                                <br>
                                                <small class="text-muted"><?= esc($hafalan['kamar']) ?> - <?= esc($hafalan['kelas']) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">Juz <?= $hafalan['juz'] ?></span>
                                        </td>
                                        <td><?= esc($hafalan['surat']) ?></td>
                                        <td>
                                            <?php if ($hafalan['status'] == 'lulus'): ?>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Lulus
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">
                                                    <i class="bi bi-x-circle me-1"></i>Tidak Lulus
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small><?= date('d M Y', strtotime($hafalan['tanggal_setor'])) ?></small>
                                        </td>
                                        <td>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDetailHafalan<?= $hafalan['hafalan_id'] ?>"
                                                    title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data hafalan
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-upload me-2"></i>
                    Import Terbaru
                </h6>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_imports)): ?>
                    <?php foreach ($recent_imports as $import): ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-file-earmark-excel text-success fs-4"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold"><?= esc($import['sumber_file']) ?></div>
                                <small class="text-muted">
                                    <?= $import['jumlah_data'] ?> data oleh <?= esc($import['nama']) ?>
                                    <br>
                                    <?= date('d M Y H:i', strtotime($import['tanggal_import'])) ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada data import
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Hafalan dari Dashboard -->
<?php if (!empty($recent_hafalan)): ?>
    <?php foreach ($recent_hafalan as $hafalan): ?>
    <div class="modal fade" id="modalDetailHafalan<?= $hafalan['hafalan_id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title text-white">
                        <i class="bi bi-book-half me-2"></i>
                        Detail Hafalan [ID: <?= $hafalan['hafalan_id'] ?>]
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-person me-2"></i>Informasi Santri</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td width="40%"><strong>Nama Santri:</strong></td>
                                            <td><strong><?= esc($hafalan['nama_santri']) ?></strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kamar:</strong></td>
                                            <td><?= esc($hafalan['kamar']) ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kelas:</strong></td>
                                            <td><?= esc($hafalan['kelas']) ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-book me-2"></i>Informasi Hafalan</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td width="40%"><strong>Juz:</strong></td>
                                            <td><span class="badge bg-primary fs-6">Juz <?= $hafalan['juz'] ?></span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Halaman:</strong></td>
                                            <td>
                                                <?php if ($hafalan['halaman']): ?>
                                                    Halaman <?= $hafalan['halaman'] ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Surat:</strong></td>
                                            <td><?= esc($hafalan['surat']) ?: '-' ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0"><i class="bi bi-check-circle me-2"></i>Status Hafalan</h6>
                                </div>
                                <div class="card-body text-center">
                                    <?php if ($hafalan['status'] == 'lulus'): ?>
                                        <div class="h3 text-success mb-2"><i class="bi bi-check-circle-fill"></i></div>
                                        <span class="badge bg-success fs-6">LULUS</span>
                                    <?php else: ?>
                                        <div class="h3 text-warning mb-2"><i class="bi bi-x-circle-fill"></i></div>
                                        <span class="badge bg-warning fs-6">TIDAK LULUS</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0"><i class="bi bi-calendar me-2"></i>Informasi Waktu</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td width="40%"><strong>Tanggal Setor:</strong></td>
                                            <td><?= date('d M Y', strtotime($hafalan['tanggal_setor'])) ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Hari:</strong></td>
                                            <td><?= date('l', strtotime($hafalan['tanggal_setor'])) ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Dibuat:</strong></td>
                                            <td><?= date('d M Y H:i', strtotime($hafalan['created_at'])) ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if ($hafalan['keterangan']): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card border-0 bg-light">
                                <div class="card-header bg-secondary text-white">
                                    <h6 class="mb-0"><i class="bi bi-chat-text me-2"></i>Keterangan</h6>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0"><?= esc($hafalan['keterangan']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Tutup
                    </button>
                    <a href="<?= base_url('/hafalan?edit_id=' . $hafalan['hafalan_id']) ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// ============================================================
// DATA DARI CONTROLLER
// Catatan: "Top 10 Surah" dan "Distribusi Penghafal" masih fallback
// ke data dummy karena Controller-nya belum dibuat.
// ============================================================

// Distribusi Per Juz
// Controller: Dashboard::getDistribusiJuz() — COUNT(*) GROUP BY juz
const distribusiJuzData = <?= json_encode($distribusi_juz ?? []) ?>;

// Distribusi Per Rentang Halaman (11 bucket)
// Controller: Dashboard::getDistribusiHalaman() — dihitung manual per rentang dari tabel hafalan
const distribusiHalamanData = <?= json_encode($distribusi_halaman ?? []) ?>;

// Top 10 Surah
// Controller: SELECT surat, COUNT(*) as total FROM hafalan GROUP BY surat ORDER BY total DESC LIMIT 10
const topSurahData = <?= json_encode(!empty($top_surah) ? $top_surah : [
    ['surat' => 'Al-Baqarah',  'total' => 97],
    ['surat' => 'Ali Imran',   'total' => 85],
    ['surat' => "An-Nisa'",    'total' => 78],
    ['surat' => 'Al-Kahfi',    'total' => 72],
    ['surat' => 'Yasin',       'total' => 68],
    ['surat' => 'Ar-Rahman',   'total' => 64],
    ['surat' => 'Al-Mulk',     'total' => 59],
    ['surat' => 'Al-Waqiah',   'total' => 54],
    ['surat' => 'Al-Fatihah',  'total' => 51],
    ['surat' => 'Al-Ikhlas',   'total' => 47],
]) ?>;

// Distribusi Penghafal Per Juz
// Controller: Dashboard::getDistribusiPenghafal() — jumlah santri per Juz berdasarkan progres terakhirnya
const distribusiPenghafalData = <?= json_encode(!empty($distribusi_penghafal) ? $distribusi_penghafal : array_map(fn($i) => ['juz' => $i, 'total_santri' => rand(2, 15)], range(1, 30))) ?>;

// ============================================================
// Shared defaults
// ============================================================
const gridColor   = 'rgba(0,0,0,0.06)';
const pointRadius = 4;
const tension     = 0.35;

// ============================================================
// CHART 1 — Donut: Lulus vs Tidak Lulus
// ============================================================
new Chart(document.getElementById('laporanChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Lulus', 'Tidak Lulus'],
        datasets: [{
            data: [
                <?= $hafalan_stats['hafalan_lulus'] ?? 0 ?>,
                <?= $hafalan_stats['hafalan_tidak_lulus'] ?? 0 ?>
            ],
            backgroundColor: ['rgba(40,167,69,0.8)', 'rgba(255,193,7,0.8)'],
            borderColor:     ['rgba(40,167,69,1)',   'rgba(255,193,7,1)'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
    }
});

// ============================================================
// CHART 2 — Line: Tren Setoran Per Juz
// ============================================================
const juzLabels = distribusiJuzData.map(d => 'Juz ' + d.juz);
const juzValues = distribusiJuzData.map(d => d.total);

new Chart(document.getElementById('juzLineChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: juzLabels,
        datasets: [{
            label: 'Jumlah Setoran',
            data: juzValues,
            borderColor: 'rgba(50,102,173,1)',
            backgroundColor: 'rgba(50,102,173,0.12)',
            borderWidth: 2.5,
            pointRadius: pointRadius,
            pointBackgroundColor: 'rgba(50,102,173,1)',
            pointHoverRadius: 6,
            tension: tension,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: { label: ctx => ' ' + ctx.parsed.y + ' setoran' }
            }
        },
        scales: {
            x: {
                ticks: {
                    font: { size: 10 },
                    maxRotation: 60,
                    autoSkip: true,
                    maxTicksLimit: 10
                },
                grid: { color: gridColor }
            },
            y: {
                beginAtZero: true,
                ticks: { font: { size: 11 } },
                grid: { color: gridColor }
            }
        }
    }
});

// ============================================================
// CHART 3 — Line: Tren Setoran Per Rentang Halaman
// ============================================================
const halamanLabels = [
    '1–50','51–100','101–150','151–200','201–250',
    '251–300','301–350','351–400','401–450','451–500','501–604'
];

new Chart(document.getElementById('halamanLineChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: halamanLabels,
        datasets: [{
            label: 'Jumlah Setoran',
            data: distribusiHalamanData,
            borderColor: 'rgba(29,158,117,1)',
            backgroundColor: 'rgba(29,158,117,0.12)',
            borderWidth: 2.5,
            pointRadius: pointRadius,
            pointBackgroundColor: 'rgba(29,158,117,1)',
            pointHoverRadius: 6,
            tension: tension,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: { label: ctx => ' ' + ctx.parsed.y + ' setoran' }
            }
        },
        scales: {
            x: {
                ticks: { font: { size: 10 }, maxRotation: 45 },
                grid: { color: gridColor }
            },
            y: {
                beginAtZero: true,
                ticks: { font: { size: 11 } },
                grid: { color: gridColor }
            }
        }
    }
});

// ============================================================
// CHART 4 — Line: Distribusi Top 10 Surah
// ============================================================
const surahLabels = topSurahData.map(d => d.surat);
const surahValues = topSurahData.map(d => d.total);

new Chart(document.getElementById('surahLineChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: surahLabels,
        datasets: [{
            label: 'Jumlah Setoran',
            data: surahValues,
            borderColor: 'rgba(186,117,23,1)',
            backgroundColor: 'rgba(186,117,23,0.12)',
            borderWidth: 2.5,
            pointRadius: pointRadius + 1,
            pointBackgroundColor: 'rgba(186,117,23,1)',
            pointHoverRadius: 7,
            tension: tension,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: { label: ctx => ' ' + ctx.parsed.y + ' setoran' }
            }
        },
        scales: {
            x: {
                ticks: { font: { size: 12 } },
                grid: { color: gridColor }
            },
            y: {
                beginAtZero: true,
                ticks: { font: { size: 11 } },
                grid: { color: gridColor }
            }
        }
    }
});

// ============================================================
// CHART 5 — Bar: Distribusi Penghafal Per Juz
// ============================================================
const penghafalLabels = distribusiPenghafalData.map(d => 'Juz ' + d.juz);
const penghafalValues = distribusiPenghafalData.map(d => d.total_santri);

new Chart(document.getElementById('penghafalBarChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: penghafalLabels,
        datasets: [{
            label: 'Jumlah Santri',
            data: penghafalValues,
            backgroundColor: 'rgba(111,66,193,0.7)',
            borderColor: 'rgba(111,66,193,1)',
            borderWidth: 1.5,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: { label: ctx => ' ' + ctx.parsed.y + ' santri' }
            }
        },
        scales: {
            x: {
                ticks: {
                    font: { size: 10 },
                    maxRotation: 60,
                    autoSkip: true,
                    maxTicksLimit: 15
                },
                grid: { display: false }
            },
            y: {
                beginAtZero: true,
                ticks: { font: { size: 11 }, precision: 0 },
                grid: { color: gridColor }
            }
        }
    }
});
</script>
<?= $this->endSection() ?>