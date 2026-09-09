<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $rows = $rows ?? [];
    $kamar_list = $kamar_list ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0">
        <i class="bi bi-person-badge me-2"></i>
        Data Asatidz
    </h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahAsatidz">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Asatidz
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Password</th>
                        <th>Kamar</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($rows)): ?>
                        <?php foreach ($rows as $row): ?>
                            <?php
                                $user = $row['user'];
                                $userId = (int) $user['user_id'];
                                $hasVault = $row['password_plain'] !== null;
                            ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?= $userId ?></span></td>
                                <td><strong><?= esc($user['nama']) ?></strong></td>
                                <td><code><?= esc($user['username']) ?></code></td>
                                <td>
                                    <span class="badge bg-primary"><?= esc($row['role_label'] ?? 'user') ?></span>
                                    <small class="text-muted">(<?= (int) ($user['role'] ?? 1) ?>)</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <code class="password-display" id="pwd-<?= $userId ?>">
                                            <?= $hasVault ? '••••••••' : '<span class="text-muted">hash only</span>' ?>
                                        </code>
                                        <?php if ($hasVault): ?>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary btn-toggle-password"
                                                    data-user-id="<?= $userId ?>"
                                                    data-plain="<?= esc($row['password_plain'], 'attr') ?>"
                                                    title="Tampilkan / sembunyikan">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        <?php else: ?>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary btn-reveal-password"
                                                    data-user-id="<?= $userId ?>"
                                                    title="Coba dekripsi">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($row['nama_kamar'])): ?>
                                        <span class="badge bg-info"><?= esc($row['nama_kamar']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditAsatidz<?= $userId ?>"
                                                title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDeleteAsatidz<?= $userId ?>"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data asatidz.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="small text-muted mb-0">
            Password login disimpan sebagai hash bcrypt. Salinan terenkripsi dipakai untuk dekripsi/tampil di halaman ini (setelah dibuat atau di-reset lewat form).
        </p>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambahAsatidz" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('/asatidz') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Asatidz</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required minlength="3" maxlength="100"
                               value="<?= esc(old('nama')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required minlength="3" maxlength="50"
                               value="<?= esc(old('username')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="text" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kamar</label>
                        <select name="kamar_id" class="form-select">
                            <option value="">— Tidak ada —</option>
                            <?php foreach ($kamar_list as $kamar): ?>
                                <option value="<?= (int) $kamar['Kamar'] ?>"
                                    <?= (string) old('kamar_id') === (string) $kamar['Kamar'] ? 'selected' : '' ?>>
                                    <?= esc($kamar['Nama_Kamar']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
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

<?php foreach ($rows as $row): ?>
    <?php
        $user = $row['user'];
        $userId = (int) $user['user_id'];
    ?>
    <div class="modal fade" id="modalEditAsatidz<?= $userId ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="<?= base_url('/asatidz/update/' . $userId) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Asatidz #<?= $userId ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required minlength="3" maxlength="100"
                                   value="<?= esc($user['nama']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required minlength="3" maxlength="50"
                                   value="<?= esc($user['username']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password baru</label>
                            <input type="text" name="password" class="form-control" minlength="6"
                                   placeholder="Kosongkan jika tidak diubah">
                            <div class="form-text">Isi untuk reset password (akan bisa didekripsi lagi).</div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_role_<?= $userId ?>" class="form-label">Role</label>
                            <select name="role" id="edit_role_<?= $userId ?>" class="form-select" required>
                                <option value="0" <?= (int) ($user['role'] ?? 1) === 0 ? 'selected' : '' ?>>Admin</option>
                                <option value="1" <?= (int) ($user['role'] ?? 1) === 1 ? 'selected' : '' ?>>User / Asatidz</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kamar</label>
                            <select name="kamar_id" class="form-select">
                                <option value="">— Tidak ada —</option>
                                <?php foreach ($kamar_list as $kamar): ?>
                                    <option value="<?= (int) $kamar['Kamar'] ?>"
                                        <?= (int) ($row['kamar_id'] ?? 0) === (int) $kamar['Kamar'] ? 'selected' : '' ?>>
                                        <?= esc($kamar['Nama_Kamar']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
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

    <div class="modal fade" id="modalDeleteAsatidz<?= $userId ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="<?= base_url('/asatidz/delete/' . $userId) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title text-danger">Hapus Asatidz</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Hapus asatidz <strong><?= esc($user['nama']) ?></strong> (<?= esc($user['username']) ?>)?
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

<script>
document.querySelectorAll('.btn-toggle-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-user-id');
        var plain = btn.getAttribute('data-plain') || '';
        var target = document.getElementById('pwd-' + id);
        var icon = btn.querySelector('i');
        if (!target) return;

        if (target.dataset.visible === '1') {
            target.textContent = '••••••••';
            target.dataset.visible = '0';
            if (icon) icon.className = 'bi bi-eye';
        } else {
            target.textContent = plain;
            target.dataset.visible = '1';
            if (icon) icon.className = 'bi bi-eye-slash';
        }
    });
});

document.querySelectorAll('.btn-reveal-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-user-id');
        var target = document.getElementById('pwd-' + id);
        fetch('<?= base_url('/asatidz/reveal') ?>/' + id, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) {
                    alert(data.message || 'Tidak bisa mendekripsi password.');
                    return;
                }
                if (target) {
                    target.textContent = data.password;
                    target.dataset.visible = '1';
                }
            })
            .catch(function () {
                alert('Gagal meminta dekripsi password.');
            });
    });
});
</script>

<?= $this->endSection() ?>
