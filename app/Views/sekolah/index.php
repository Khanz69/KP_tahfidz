<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $kurikulum = $kurikulum ?? null;
    $kamar_list = $kamar_list ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0">
        <i class="bi bi-building me-2"></i>
        Data Sekolah
    </h2>
</div>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-calendar3 me-2"></i>
                    Kurikulum / Tahun Ajaran
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('/sekolah/kurikulum') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                        <input type="number" name="tahun_ajaran" id="tahun_ajaran" class="form-control"
                               min="1900" max="2100" required
                               value="<?= esc(old('tahun_ajaran', $kurikulum['Tahun_Ajaran'] ?? date('Y'))) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" required
                               value="<?= esc(old('start_date', $kurikulum['Start_Date'] ?? '')) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="uts" class="form-label">UTS</label>
                        <input type="date" name="uts" id="uts" class="form-control" required
                               value="<?= esc(old('uts', $kurikulum['UTS'] ?? '')) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="uas" class="form-label">UAS</label>
                        <input type="date" name="uas" id="uas" class="form-control" required
                               value="<?= esc(old('uas', $kurikulum['UAS'] ?? '')) ?>">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Kurikulum
                        </button>
                    </div>
                </form>

                <?php if ($kurikulum): ?>
                    <form action="<?= base_url('/sekolah/kurikulum/delete') ?>" method="post" class="mt-3"
                          onsubmit="return confirm('Kosongkan data kurikulum?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>
                            Kosongkan Kurikulum
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-door-open me-2"></i>
                    Data Kamar
                </h5>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKamar">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Kamar
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama Kamar</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($kamar_list)): ?>
                                <?php foreach ($kamar_list as $kamar): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary"><?= (int) $kamar['Kamar'] ?></span>
                                        </td>
                                        <td><?= esc($kamar['Nama_Kamar']) ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEditKamar<?= (int) $kamar['Kamar'] ?>"
                                                        title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalDeleteKamar<?= (int) $kamar['Kamar'] ?>"
                                                        title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        Belum ada data kamar.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kamar -->
<div class="modal fade" id="modalTambahKamar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('/sekolah/kamar') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_kamar_baru" class="form-label">Nama Kamar</label>
                        <input type="text" name="nama_kamar" id="nama_kamar_baru" class="form-control" required maxlength="100">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($kamar_list as $kamar): ?>
    <!-- Modal Edit -->
    <div class="modal fade" id="modalEditKamar<?= (int) $kamar['Kamar'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="<?= base_url('/sekolah/kamar/update/' . (int) $kamar['Kamar']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Kamar #<?= (int) $kamar['Kamar'] ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Kamar</label>
                            <input type="text" name="nama_kamar" class="form-control" required maxlength="100"
                                   value="<?= esc($kamar['Nama_Kamar']) ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="modalDeleteKamar<?= (int) $kamar['Kamar'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="<?= base_url('/sekolah/kamar/delete/' . (int) $kamar['Kamar']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title text-danger">Hapus Kamar</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Hapus kamar <strong><?= esc($kamar['Nama_Kamar']) ?></strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?= $this->endSection() ?>
