# Ringkasan Primary Key dan Foreign Key

## 1. Entitas Santri
- Tabel: `santri`
- Primary Key: `santri_id`
- Foreign Key: tidak ada relasi langsung ke tabel lain di kode project saat ini
- CRUD:
  - Create: `Santri::store()` -> insert data santri
  - Read: `SantriModel::findAll()`, `SantriModel::getSantriWithStats()`
  - Update: `Santri::update($id)`
  - Delete: `Santri::delete($id)`
- Hubungan:
  - `hafalan.santri_id` mengarah ke `santri.santri_id`
  - `laporan.santri_id` mengarah ke `santri.santri_id`

## 2. Entitas Hafalan
- Tabel: `hafalan`
- Primary Key: `hafalan_id`
- Foreign Key:
  - `santri_id` -> `santri.santri_id`
- Nama relasi yang benar di project ini: `fk_hafalan_santri`
- CRUD:
  - Create: `Hafalan::store()` -> insert ke tabel `hafalan`
  - Read: `HafalanModel::getHafalanWithSantri()`, `getHafalanBySantri($santri_id)`
  - Update: `Hafalan::update($id)`
  - Delete: `Hafalan::delete($id)`
- Catatan penting:
  - Di kode project yang ada, tidak ditemukan definisi `fk_penilaian_hafalan`
  - Relasi `hafalan` ke `penilaian` belum dideklarasikan secara eksplisit di model maupun migration yang terlihat

## 3. Entitas Laporan
- Tabel: `laporan`
- Primary Key: `laporan_id`
- Foreign Key:
  - `santri_id` -> `santri.santri_id`
- CRUD:
  - Create: `Laporan::store()`
  - Read: `LaporanModel::getLaporanWithDetails()`, `getLaporanByJenis($jenis_laporan)`
  - Update: `Laporan::update($id)`
  - Delete: `Laporan::delete($id)`
- Catatan:
  - Entitas laporan saat ini menggunakan `santri_id`, bukan `hafalan_id`, sesuai perubahan yang dicatat di project

## 4. Entitas Penilaian
- Tabel: `penilaian`
- Primary Key: tidak didefinisikan di model saat ini
  - `PenilaianModel` memiliki `protected $primaryKey = null;`
- Foreign Key:
  - Tidak ditemukan constraint `fk_penilaian_hafalan` di kode project yang terlihat
  - Kolom `Id_Hafalan` ada di model, tetapi belum ada definisi FK yang jelas di database/model
  - Jika memang ada relasi ke `hafalan`, itu seharusnya dibuat di schema SQL atau migration, bukan di PHP model
- CRUD:
  - Create: `PenilaianController::simpan()` -> insert data ke `penilaian`
  - Read: `PenilaianModel::getPenilaianLengkap()`
  - Update: tidak ada method update yang terlihat di model/controller saat ini
  - Delete: tidak ada method delete yang terlihat di model/controller saat ini

## Ringkasan Relasi yang Terlihat di Project

1. `santri` -> `hafalan`
   - `hafalan.santri_id` = FK ke `santri.santri_id`

2. `santri` -> `laporan`
   - `laporan.santri_id` = FK ke `santri.santri_id`

3. `santri` -> `penilaian` (jika ada di DB)
   - `penilaian.santri_id` = FK ke `santri.santri_id`

4. `hafalan` -> `penilaian` (belum ada di code yang teridentifikasi)
   - `fk_penilaian_hafalan` tidak ditemukan

## Kesimpulan
Relasi yang benar dan terlihat saat ini adalah:
- `fk_hafalan_santri` pada tabel `hafalan`
- `fk_laporan_santri` pada tabel `laporan`

Sedangkan `fk_penilaian_hafalan` tidak ada di project ini berdasarkan pengecekan kode dan model yang aktif. Jika nanti Anda ingin menambahkan relasi `penilaian` ke `hafalan`, maka perlu dibuat di migration/schema database dengan constraint `FOREIGN KEY (hafalan_id) REFERENCES hafalan(hafalan_id)`.

## Catatan Perubahan Entitas
- Entitas Hafalan:
  - Penambahan field `ayat`
  - Penambahan input `ayat` di view hafalan
- Entitas Laporan:
  - Perubahan relasi dari `hafalan_id` ke `santri_id`
  - Export laporan berangkat dari data santri dan hafalan yang di-filter berdasarkan `santri_id`
- Entitas Penilaian:
  - Tidak memiliki PK tunggal yang jelas di model saat ini
  - Belum ada deklarasi FK ke `hafalan` di code yang terlihat
