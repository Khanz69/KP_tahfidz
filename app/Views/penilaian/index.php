<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $santri = $santri ?? []; ?>

<div class="container mt-4">
    <h3 class="mb-4">Form Input Nilai</h3>

<form action="<?= base_url('nilai/simpan') ?>" method="post">
    <?= csrf_field() ?>

    <!-- Santri -->
    <div class="mb-3">
        <label for="santri_id" class="form-label">Nama Santri</label>
        <select name="santri_id" id="santri_id" class="form-select" required>
            <option value="">-- Pilih Santri --</option>
            <?php foreach ($santri as $s): ?>
                <option value="<?= $s['santri_id']; ?>">
                    <?= $s['nama_santri']; ?> (<?= $s['kelas']; ?>)
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <!-- Hafalan -->
    <div class="mb-3">
        <label for="Id_Hafalan" class="form-label">Hafalan / Surah</label>
        <select name="Id_Hafalan" id="Id_Hafalan" class="form-select" required>
            <option value="">-- Pilih Hafalan --</option>
        </select>
    </div>

    <!-- Nilai Kelancaran -->
    <div class="mb-3">
        <label class="form-label">Nilai Kelancaran</label>
        <div class="d-flex flex-wrap gap-3">
            <?php for ($i = 20; $i <= 100; $i += 10): ?>
                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="Nilai_Kelancaran"
                           id="kelancaran<?= $i ?>"
                           value="<?= $i ?>"
                           required>
                    <label class="form-check-label" for="kelancaran<?= $i ?>">
                        <?= $i ?>
                    </label>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Nilai Makhroj -->
    <div class="mb-3">
        <label class="form-label">Nilai Makhroj</label>
        <div class="d-flex flex-wrap gap-3">
            <?php for ($i = 20; $i <= 100; $i += 10): ?>
                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="Nilai_Makhroj"
                           id="makhroj<?= $i ?>"
                           value="<?= $i ?>"
                           required>
                    <label class="form-check-label" for="makhroj<?= $i ?>">
                        <?= $i ?>
                    </label>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Nilai Akhir -->
    <div class="mb-3">
        <label for="Nilai" class="form-label">Nilai Akhir</label>
        <input type="text"
               name="Nilai"
               id="Nilai"
               class="form-control"
               readonly
               placeholder="Terhitung otomatis">
    </div>

    <!-- Tombol -->
    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan Nilai</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
</form>

</div>

<script>

function hitungNilai() {
    const kelancaran = document.querySelector('input[name="Nilai_Kelancaran"]:checked')?.value;
    const makhroj    = document.querySelector('input[name="Nilai_Makhroj"]:checked')?.value;

    if (kelancaran && makhroj) {
        const nilai = ((parseInt(kelancaran) + parseInt(makhroj)) / 2).toFixed(0);
        document.getElementById('Nilai').value = nilai;
    }
}

document.querySelectorAll('input[name="Nilai_Kelancaran"]').forEach(el =>
    el.addEventListener('change', hitungNilai)
);
document.querySelectorAll('input[name="Nilai_Makhroj"]').forEach(el =>
    el.addEventListener('change', hitungNilai)
);


document.getElementById('santri_id').addEventListener('change', function () {
    const santriId = this.value;
    const hafalanSelect = document.getElementById('Id_Hafalan');

    hafalanSelect.innerHTML = '<option value="">-- Pilih Hafalan --</option>';

    if (!santriId) return;

    fetch(`<?= base_url('penilaian/hafalan'); ?>/${santriId}`)
        .then(response => response.json())
        .then(data => {
            data.forEach(h => {
                const option = document.createElement('option');
                option.value = h.hafalan_id;

                // Label informatif TANPA kolom fiktif
                option.textContent =
                    `Juz ${h.juz}` +
                    (h.surat ? ` - ${h.surat}` : '') +
                    (h.halaman ? ` (Hal ${h.halaman})` : '') +
                    ` | ${h.tanggal_setor}`;

                hafalanSelect.appendChild(option);
            });
        });
});
</script>



<?= $this->endSection() ?>
