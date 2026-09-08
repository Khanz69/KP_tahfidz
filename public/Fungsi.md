# Laporan Pemanggilan Fungsi pada Model, Controller, dan View

Dokumen ini mencatat fungsi-fungsi yang dipanggil dalam arsitektur aplikasi berdasarkan file yang ada di proyek.

---

## 1. Model

### 1.1 AuthModel
- `getUser(string $username)`
  - Digunakan untuk mengambil data user berdasarkan username.
  - Dipanggil dari: `AuthController::loginCheck()`

- `updatePassword($id, $hash)`
  - Dipakai untuk memperbarui password user.

### 1.2 HafalanModel
- `getHafalanWithSantri()`
  - Mengambil data hafalan dengan join ke tabel `santri`.
  - Dipanggil dari:
    - `Hafalan::index()`
    - `Dashboard::export()`
    - `Laporan::jenis($jenis)`

- `getHafalanBySantri($santri_id)`
  - Mengambil data hafalan berdasarkan santri tertentu.
  - Dipanggil dari:
    - `Santri::detail($id)`
    - `PenilaianController::getHafalanBySantri($santri_id)`

- `getHafalanStats()`
  - Menghitung total hafalan, lulus, tidak lulus, dan santri aktif.
  - Dipanggil dari:
    - `Dashboard::index()`

- `getHafalanByDateRange($start_date, $end_date)`
  - Mengambil hafalan berdasarkan rentang tanggal.
  - Tidak dipanggil saat ini dalam controller utama.

### 1.3 LaporanModel
- `getLaporanWithDetails()`
  - Mengambil data laporan dengan join ke `santri` dan `hafalan`.
  - Dipanggil dari:
    - `Laporan::index()`
    - `Dashboard::export()`
    - `Laporan::print($id)`

- `getLaporanByJenis($jenis_laporan)`
  - Mengambil laporan berdasarkan tipe (`mingguan`, `bulanan`, `semesteran`).
  - Dipanggil dari:
    - `Laporan::jenis($jenis)`

- `getLaporanStats()`
  - Menghitung statistik laporan.
  - Dipanggil dari:
    - `Dashboard::index()`

### 1.4 LogImportModel
- `getLogImportWithUser()`
  - Mengambil log import dengan data user (nama, username, role).
  - Belum dipanggil dalam controller saat ini.

- `getImportStats()`
  - Menghitung total import, total data yang diimpor, dan terakhir import.
  - Dipanggil dari:
    - `Dashboard::index()`

- `getRecentImports($limit = 10)`
  - Menampilkan import terbaru dengan join ke `user`.
  - Dipanggil dari:
    - `Dashboard::index()`

### 1.5 SantriModel
- `getSantriWithStats()`
  - Mengambil data santri dengan statistik hafalan dan tanggal setoran terakhir.
  - Dipanggil dari:
    - `Santri::index()`
    - `Dashboard::export()`

- `getSantriByAngkatan($angkatan = null)`
  - Menampilkan santri berdasarkan angkatan.
  - Belum dipanggil saat ini.

### 1.6 UserModel
- `verifyUser($username, $password)`
  - Verifikasi login user.
  - Dipanggil dari:
    - `AuthController::loginCheck()`

- `getUsersByRole($role)`
  - Menampilkan user berdasarkan role.
  - Belum dipanggil saat ini.

- `getUserStats()`
  - Menghitung statistik user.
  - Dipanggil dari:
    - `Dashboard::index()`

- `hashPassword(array $data)`
  - Proses hashing password sebelum insert/update.
  - Dipanggil otomatis oleh framework saat insert/update pada model.

---

## 2. Controller

### 2.1 AuthController
- `login()`
  - Menampilkan halaman login.
  - Route: `/login`, `/`

- `loginCheck()`
  - Memproses login user.
  - Memanggil:
    - `AuthModel->getUser()`
    - `UserModel->verifyUser()`

- `logout()`
  - Melakukan logout session.

### 2.2 Dashboard
- `__construct()`
  - Inisialisasi model: `SantriModel`, `HafalanModel`, `LaporanModel`, `UserModel`, `LogImportModel`.

- `index()`
  - Menyiapkan data dashboard utama.
  - Memanggil:
    - `getSantriStats()`
    - `HafalanModel->getHafalanStats()`
    - `LaporanModel->getLaporanStats()`
    - `UserModel->getUserStats()`
    - `LogImportModel->getImportStats()`
    - `getRecentHafalan()`
    - `LogImportModel->getRecentImports(5)`
    - `getChartData()`
    - `getTopSantriByHalaman(10)`
    - `getDistribusiPenghafal()`
    - `getDistribusiJuz()`
    - `getDistribusiHalaman()`

- `export()`
  - Menyiapkan halaman export data.
  - Memanggil:
    - `SantriModel->getSantriWithStats()`
    - `HafalanModel->getHafalanWithSantri()`
    - `LaporanModel->getLaporanWithDetails()`

- `exportDownload($type = 'santri', $format = 'excel')`
  - Membuat file export Excel/CSV.
  - Memanggil:
    - `SantriObjectify->fromRows()`
    - `ExportExcel->santri()` / `hafalan()` / `laporan()` / `all()`
    - `ExportExcel->santriCsv()` / `toCsv()`

- `getSantriStats()`
  - Query statistik santri di controller.

- `getRecentHafalan()`
  - Query data hafalan terbaru di controller.

- `getChartData()`
  - Mengambil data grafik per bulan.

- `getTopSantriByHalaman($limit = 10)`
  - Mengambil 10 santri dengan total halaman tertinggi.

- `getDistribusiPenghafal()`
  - Mengambil data distribusi penghafal.

- `getDistribusiJuz()`
  - Mengambil statistik distribusi per juz.

- `getDistribusiHalaman()`
  - Mengambil statistik distribusi halaman.

### 2.3 Hafalan
- `index()`
  - Menampilkan halaman hafalan.
  - Memanggil:
    - `HafalanModel->getHafalanWithSantri()`
    - `SantriModel->findAll()`

- `create()`
  - Redirect ke halaman hafalan dengan filter santri_id.

- `store()`
  - Menyimpan data hafalan baru.
  - Memanggil:
    - `HafalanModel->insert($data)`

- `edit($id)`
  - Redirect ke form edit hafalan.

- `update($id)`
  - Memperbarui data hafalan.
  - Memanggil:
    - `HafalanModel->find($id)`
    - `HafalanModel->update($id, $data)`

- `delete($id)`
  - Menghapus data hafalan.
  - Memanggil:
    - `HafalanModel->find($id)`
    - `HafalanModel->delete($id)`

- `filter()`
  - Menampilkan hafalan yang difilter berdasarkan tanggal/status/santri.
  - Menggunakan query builder langsung melalui `$this->hafalanModel->db->table(...)`.

- `getSurahByJuz()`
  - Mengambil daftar surat berdasarkan juz via `QuranLibrary`.

### 2.4 Laporan
- `index()`
  - Menampilkan daftar laporan.
  - Memanggil:
    - `LaporanModel->getLaporanWithDetails()`
    - `SantriModel->findAll()`

- `create()`
  - Redirect ke halaman laporan dengan prefill santri.

- `store()`
  - Menyimpan data laporan baru.
  - Memanggil:
    - `LaporanModel->insert($data)`

- `edit($id)`
  - Redirect ke edit laporan.

- `update($id)`
  - Memperbarui data laporan.
  - Memanggil:
    - `LaporanModel->find($id)`
    - `LaporanModel->update($id, $data)`

- `delete($id)`
  - Menghapus laporan.
  - Memanggil:
    - `LaporanModel->find($id)`
    - `LaporanModel->delete($id)`

- `jenis($jenis)`
  - Menampilkan laporan berdasarkan kategori.
  - Memanggil:
    - `LaporanModel->getLaporanByJenis($jenis)`
    - `HafalanModel->getHafalanWithSantri()`

- `print($id)`
  - Menyiapkan halaman print laporan.
  - Memanggil:
    - `LaporanModel->getLaporanWithDetails()`

### 2.5 Santri
- `index()`
  - Menampilkan data santri.
  - Memanggil:
    - `SantriModel->getSantriWithStats()`

- `detail($id)`
  - Menampilkan detail santri.
  - Memanggil:
    - `SantriModel->find($id)`
    - `HafalanModel->getHafalanBySantri($id)`
    - `getHafalanStatsBySantri($id)`

- `store()`
  - Menyimpan data santri baru.
  - Memanggil:
    - `SantriModel->insert($data)`

- `update($id)`
  - Memperbarui data santri.
  - Memanggil:
    - `SantriModel->find($id)`
    - `SantriModel->update($id, $data)`

- `delete($id)`
  - Menghapus data santri.
  - Memanggil:
    - `SantriModel->find($id)`
    - `SantriModel->delete($id)`

- `getHafalanStatsBySantri($santri_id)`
  - Query khusus statistik hafalan per santri.

### 2.6 PenilaianController
- `index()`
  - Menampilkan halaman penilaian.
  - Memanggil:
    - `SantriModel->findAll()`

- `getHafalanBySantri($santri_id)`
  - Mengirim data hafalan santri dalam format JSON.
  - Memanggil:
    - `HafalanModel->getHafalanBySantri($santri_id)`

- `simpan()`
  - Menyimpan penilaian santri.
  - Memanggil:
    - `PenilaianModel->insert($insertData)`

---

## 3. View

### 3.1 Fungsi / helper yang dipakai di view
Berikut fungsi yang dipakai dalam file template Blade/HTML CodeIgniter (`.php` view):

- `view('dashboard/index', $data)`
  - Dipanggil dari `Dashboard::index()`

- `view('hafalan/index', $data)`
  - Dipanggil dari `Hafalan::index()`, `Hafalan::filter()`

- `view('laporan/index', $data)`
  - Dipanggil dari `Laporan::index()`, `Laporan::jenis($jenis)`

- `view('santri/detail', $data)`
  - Dipanggil dari `Santri::detail($id)`

- `view('penilaian/index', [...])`
  - Dipanggil dari `PenilaianController::index()`

- `esc($value)`
  - Digunakan untuk escaping output terhadap XSS.
  - Contoh dipakai di view dashboard dan santri.

- `session()->get('userSession')`
  - Digunakan di layout utama untuk mengecek sesi user.

- `session()->get('userData')->nama`
  - Menampilkan nama user yang login.

- `redirect()->to('/...')`
  - Digunakan pada controller, bukan view, tetapi menjadi alur navigasi aplikasi yang terlihat saat page berpindah.

### 3.2 View utama yang memanggil data
- `app/Views/dashboard/index.php`
  - Membaca data:
    - `$santri_stats`
    - `$hafalan_stats`
    - `$laporan_stats`
    - `$recent_imports`
    - `$top_santri_halaman`
    - `$distribusi_penghafal`
    - `$distribusi_juz`
    - `$distribusi_halaman`

- `app/Views/hafalan/index.php`
  - Membaca data:
    - `$hafalan`
    - `$santri`
    - `$openEditId`
    - `$prefillSantriId`

- `app/Views/laporan/index.php`
  - Membaca data:
    - `$laporan`
    - `$santri`
    - `$openEditId`
    - `$prefillSantriId`

- `app/Views/santri/index.php`
  - Membaca data:
    - `$santri`

- `app/Views/santri/detail.php`
  - Membaca data:
    - `$santri`
    - `$hafalan`
    - `$hafalan_stats`

---

## 4. Kesimpulan Singkat

Fungsi paling utama yang dipanggil dalam arus aplikasi adalah:

- Model:
  - `getHafalanWithSantri()`
  - `getHafalanBySantri()`
  - `getLaporanWithDetails()`
  - `getSantriWithStats()`
  - `getImportStats()`
  - `getRecentImports()`
  - `getUserStats()`

- Controller:
  - `Dashboard::index()`
  - `Hafalan::index()`
  - `Laporan::index()`
  - `Santri::detail()`
  - `PenilaianController::getHafalanBySantri()`

- View:
  - `view()`
  - `esc()`
  - `session()->get()`

Dokumen ini dapat dipakai sebagai referensi cepat untuk tracking fungsi yang berlaku di aplikasi.
