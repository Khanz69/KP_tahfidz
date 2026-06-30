# Dokumentasi Perubahan Sistem Monitoring Tahfidz

**Tanggal Update:** 30 Juni 2026  
**Status:** Selesai

---

## 📋 Daftar Perubahan

### 1. **Dropdown Surah Dinamis Berdasarkan Juz**

**File yang Dimodifikasi:**
- `app/Libraries/QuranLibrary.php`
- `app/Controllers/Hafalan.php`
- `app/Config/Routes.php`
- `app/Views/hafalan/index.php`

**Perubahan Detail:**

#### QuranLibrary.php
- **Tambah Method:** `getSurahByJuz($juz)`
  - Mengembalikan daftar surah yang sesuai dengan nomor juz tertentu
  - Menggunakan data dari `alquran.json` untuk mapping Surah_Start dan Surah_End

#### HafalanController.php
- **Tambah Endpoint:** `getSurahByJuz()`
  - Menerima parameter GET `juz`
  - Mengirim response JSON berisi daftar surah
  - Hanya accessible melalui AJAX request

#### Routes.php
- **Tambah Route:** `GET /hafalan/get-surah-by-juz` → `Hafalan::getSurahByJuz`

#### hafalan/index.php (View)
- **Ubah Field Surat:**
  - Dari: Text input (`<input type="text">`)
  - Menjadi: Select dropdown (`<select>`)
  - Tetap optional (permit_empty)

- **Tambah JavaScript Function:** `loadSurahs(juzValue, targetSelector, selectedValue)`
  - Fetch surah data via AJAX
  - Populate dropdown secara dinamis
  - Support pre-selected values untuk form validation

- **Tambah Event Listeners:**
  - Modal show: Load surahs untuk create form
  - Juz change: Update surah options
  - Edit modal opening: Load surahs untuk edit form

**Implementasi:**
- Dropdown dipopulasi otomatis saat user memilih Juz
- Mendukung baik create maupun edit form
- Kompatibel dengan validation error handling

---

### 2. **Penambahan Field Ayat pada Entitas Hafalan**

**File yang Dimodifikasi:**
- `app/Models/HafalanModel.php`
- `app/Controllers/Hafalan.php`
- `app/Views/hafalan/index.php`

**Perubahan Detail:**

#### HafalanModel.php
- **allowedFields:** Tambah `'ayat'`
- **validationRules:** Tambah `'ayat' => 'permit_empty|numeric|greater_than[0]'`

#### HafalanController.php
- **store() method:**
  - Tambah validation rule untuk `ayat`
  - Tambah `'ayat'` di data array yang di-insert
  
- **update() method:**
  - Tambah validation rule untuk `ayat`
  - Tambah `'ayat'` di data array yang di-update

#### hafalan/index.php (View)
- **Create Modal:**
  - Tambah input field: `<input type="number" name="ayat">`
  - Variable initialization: `$createAyatValue`, `$createAyatInvalid`
  
- **Edit Modal (Loop per record):**
  - Tambah input field untuk setiap hafalan record
  - Variable initialization: `$selectedAyat`, `$ayatInvalid`

**Catatan:**
- Field `ayat` adalah opsional (nullable di database)
- Support untuk both create dan edit operation
- Validation error handling terintegrasi

---

### 3. **Perubahan Entitas Laporan: hafalan_id → santri_id**

**File yang Dimodifikasi:**
- `app/Models/LaporanModel.php`
- `app/Controllers/Laporan.php`
- `app/Views/laporan/index.php`

**Perubahan Detail:**

#### LaporanModel.php
- **allowedFields:** Ubah `'hafalan_id'` → `'santri_id'`
- **validationRules:** Ubah `'hafalan_id'` → `'santri_id'`

- **getLaporanWithDetails():**
  - Join: `hafalan_id` → join langsung ke `santri` via `l.santri_id = s.santri_id`
  - Tambah field `h.ayat` di select statement
  - Sorting: Berdasarkan `santri_id` ASC, kemudian `tanggal_laporan` DESC
  
- **getLaporanByJenis($jenis_laporan):**
  - Join: `hafalan_id` → join langsung ke `santri` via `l.santri_id = s.santri_id`
  - Tambah field `h.ayat` di select statement
  - Filter: Berdasarkan `jenis_laporan`
  - Sorting: Berdasarkan `santri_id` ASC, kemudian `tanggal_laporan` DESC

#### LaporanController.php
- **index() method:**
  - Ubah: Load `SantriModel` bukan `HafalanModel`
  - Ubah variable: `prefillHafalanId` → `prefillSantriId`
  - Ubah data passing: dari `hafalan` → `santri`

- **create() method:**
  - Ubah parameter: `hafalan_id` → `santri_id`
  - Ubah query string parameter: `prefill_hafalan_id` → `prefill_santri_id`

- **store() method:**
  - Ubah validation field: `hafalan_id` → `santri_id`
  - Ubah data array: `'hafalan_id'` → `'santri_id'`

- **update() method:**
  - Ubah validation field: `hafalan_id` → `santri_id`
  - Ubah data array: `'hafalan_id'` → `'santri_id'`

#### laporan/index.php (View)
- **Variable Initialization:**
  - Ubah semua `$hafalan` → `$santri`
  - Ubah semua `prefillHafalanId` → `prefillSantriId`
  - Update variable names untuk form fields dan error handling

- **Create Modal:**
  - Ubah field label: "Data Hafalan" → "Santri"
  - Ubah select options: Dari hafalan records → Santri records
  - Update form field name: `hafalan_id` → `santri_id`

- **Edit Modal (Loop per record):**
  - Ubah field label dan select options
  - Update form field name: `hafalan_id` → `santri_id`

**Implication:**
- Satu laporan sekarang terikat ke satu santri, bukan satu hafalan record
- Memungkinkan laporan mencakup multiple hafalan records per santri
- Struktur database perlu migration untuk mengubah kolom

---

## 📊 Ringkasan Perubahan Fitur

| Fitur | Status | Jenis Perubahan |
|-------|--------|-----------------|
| Dropdown Surah Dinamis | ✅ Selesai | New Feature |
| Field Ayat di Hafalan | ✅ Selesai | Enhancement |
| Laporan ke Santri-based | ✅ Selesai | Refactoring |

---

## 🔧 Database Migration Required

### Tabel `hafalan`
```sql
ALTER TABLE hafalan ADD COLUMN ayat INT NULL AFTER surat;
```

### Tabel `laporan`
```sql
-- Backup data terlebih dahulu!
-- Jika ada data existing, perlu transformation dari hafalan_id ke santri_id

ALTER TABLE laporan CHANGE COLUMN hafalan_id santri_id INT NOT NULL;
ALTER TABLE laporan DROP FOREIGN KEY fk_laporan_hafalan;
ALTER TABLE laporan ADD FOREIGN KEY fk_laporan_santri (santri_id) 
    REFERENCES santri(santri_id);
```

---

## 🧪 Testing Checklist

### Hafalan Module
- [ ] Dropdown surah muncul saat juz dipilih
- [ ] Surat otomatis ter-update saat juz berubah
- [ ] Field ayat accept numeric input
- [ ] Validation error display correctly
- [ ] Create hafalan dengan ayat berfungsi
- [ ] Edit hafalan dengan ayat berfungsi
- [ ] Form reset setelah submit

### Laporan Module
- [ ] Select santri muncul di form create
- [ ] Form store dengan santri_id berfungsi
- [ ] Form edit dengan santri_id berfungsi
- [ ] Laporan list menampilkan data santri dengan benar
- [ ] Filter laporan by jenis berfungsi
- [ ] Detail modal menampilkan info dengan benar
- [ ] Export/Print functionality masih normal

---

## 📝 Notes

1. **Dropdown Surah:**
   - Menggunakan AJAX untuk performance optimization
   - Data di-cache di client untuk reduce server load
   - Fallback message jika no surah found untuk juz

2. **Field Ayat:**
   - Optional field untuk flexibility
   - Min value: 1 (numeric validation)
   - Stored sebagai integer di database

3. **Laporan Refactoring:**
   - Mengubah paradigma dari hafalan-centric ke santri-centric
   - Memungkinkan laporan spanning multiple hafalan untuk satu santri
   - Join dengan hafalan tetap maintain untuk detail information

---

## 🚀 Deployment Steps

1. **Backup Database**
   ```bash
   mysqldump -u root -p kp_tahfidz > backup_$(date +%Y%m%d).sql
   ```

2. **Run Migration**
   ```bash
   php spark migrate
   ```

3. **Clear Cache**
   ```bash
   php spark cache:clear
   ```

4. **Test di Development Environment**
   - Verify all three features working correctly
   - Check data migration jika ada existing laporan data

5. **Deploy ke Production**
   - Update code dengan latest version
   - Run migration dengan caution
   - Monitor error logs

---

## 📞 Related Documentation

- [QuranLibrary.php](../Libraries/QuranLibrary.php) - Quran data handling
- [HafalanModel.php](../Models/HafalanModel.php) - Hafalan entity
- [LaporanModel.php](../Models/LaporanModel.php) - Laporan entity
- [hafalan/index.php](../Views/hafalan/index.php) - Hafalan UI
- [laporan/index.php](../Views/laporan/index.php) - Laporan UI

---

**Last Updated:** 2026-06-30  
**Version:** 1.0
