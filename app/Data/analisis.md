# Analisis UML Diagrams (Tanpa Gambar)

## 1. CLASS DIAGRAM

### Definisi
Class Diagram adalah diagram yang menunjukkan struktur statis sistem dengan menampilkan kelas-kelas, atribut, metode, dan hubungan antar kelas dalam sebuah sistem.

### Tujuan
- Mendeskripsikan struktur sistem dari perspektif pemrograman berorientasi objek
- Menunjukkan hubungan dan ketergantungan antar kelas
- Mendokumentasikan API (Application Programming Interface)
- Memandu implementasi kode

### Komponen Utama

#### 1. **Kelas (Class)**
```
┌─────────────────┐
│    ClassName    │  <- Nama Kelas
├─────────────────┤
│ - attribute1    │  <- Atribut/Properties
│ - attribute2    │     (dengan tipe data)
├─────────────────┤
│ + method1()     │  <- Method/Operasi
│ + method2()     │     (dengan parameter)
└─────────────────┘
```

#### 2. **Visibility (Visibilitas)**
- **+ (Public)**: Dapat diakses dari mana saja
- **- (Private)**: Hanya dapat diakses dari dalam kelas itu sendiri
- **# (Protected)**: Dapat diakses dari dalam kelas dan subkelas
- **~ (Package)**: Dapat diakses dalam package yang sama

#### 3. **Atribut (Attribute)**
Format: `visibility name : type = defaultValue`
Contoh:
- `- userId : int = 0`
- `+ userName : string`
- `# isActive : boolean = true`

#### 4. **Method (Operasi)**
Format: `visibility name(parameter) : returnType`
Contoh:
- `+ login(email: string, password: string) : boolean`
- `- validateEmail(email: string) : boolean`
- `# encryptPassword(password: string) : string`

### Hubungan Antar Kelas

#### 1. **Association (Asosiasi)**
Hubungan umum antara dua kelas yang menunjukkan ada koneksi.
```
Santri -------- Guardian
(Santri memiliki wali)
```
- **Unidirectional**: Satu arah (dengan tanda panah)
- **Bidirectional**: Dua arah
- **Multiplicity**: Menunjukkan jumlah relasi
  - `1` : Tepat satu
  - `0..1` : Nol atau satu
  - `*` : Nol atau lebih
  - `1..*` : Satu atau lebih
  - `3..5` : Tiga sampai lima

Contoh multiplicity:
- `Santri 1 -------- * Hafalan` (Satu santri bisa memiliki banyak hafalan)
- `User 1 -------- 1 Profile` (Satu user memiliki satu profil)

#### 2. **Aggregation (Agregasi)**
Hubungan "has-a" yang lebih lemah, bagian bisa hidup sendiri tanpa keseluruhan.
```
Company ◇-------- Employee
(Perusahaan memiliki karyawan, tapi karyawan bisa ada tanpa perusahaan)
```
Ditandai dengan: Diamond shape yang kosong

#### 3. **Composition (Komposisi)**
Hubungan "has-a" yang kuat, bagian tidak bisa hidup tanpa keseluruhan.
```
Car ♦-------- Engine
(Mobil terdiri dari engine, engine tidak bisa ada tanpa mobil dalam konteks ini)
```
Ditandai dengan: Diamond shape yang penuh

#### 4. **Inheritance (Pewarisan/Generalisasi)**
Hubungan "is-a" antara kelas induk dan kelas turunan.
```
         User
          ▲
          │ (inheritance)
          │
    ┌─────┴─────┐
    │           │
 Admin       Teacher
```
Ditandai dengan: Garis dengan segitiga kosong di ujung kelas induk

#### 5. **Realization (Implementasi)**
Hubungan antara kelas dengan interface yang diimplementasikannya.
```
         <<interface>>
          Authenticatable
          ▲ ─ ─ ─ ─ ─ ─ ─
          │  (implements)
          │ (garis putus-putus)
          │
          User
```

#### 6. **Dependency (Ketergantungan)**
Hubungan menggunakan antara kelas, perubahan di satu kelas bisa mempengaruhi yang lain.
```
HafalanController ─ ─ ─ ─> HafalanModel
(HafalanController bergantung pada HafalanModel)
```
Ditandai dengan: Garis putus-putus dengan panah

### Contoh Class Diagram untuk Aplikasi Tahfidz

```
Kelas User:
┌─────────────────────────────┐
│          User               │
├─────────────────────────────┤
│ - userId : int              │
│ - username : string         │
│ - email : string            │
│ - password : string         │
│ - role : string             │
│ - createdAt : datetime      │
├─────────────────────────────┤
│ + login() : boolean         │
│ + logout() : void           │
│ + changePassword() : void   │
│ - validateEmail() : boolean │
└─────────────────────────────┘
         ▲
         │ (inheritance)
    ┌────┴─────┬──────────┐
    │          │          │
  Admin     Teacher    Guardian

Kelas Santri:
┌──────────────────────────────┐
│         Santri               │
├──────────────────────────────┤
│ - santriId : int             │
│ - nama : string              │
│ - nis : string               │
│ - tangalLahir : date         │
│ - jenisPembelajaran : string │
├──────────────────────────────┤
│ + getNamaSurah() : string    │
│ + getProgress() : float      │
│ + updateHafalan() : void     │
└──────────────────────────────┘
    ▲
    │ (composition)
    │
Hafalan (1..* hafalans per santri)
┌──────────────────────────────┐
│       Hafalan                │
├──────────────────────────────┤
│ - hafalanId : int            │
│ - surahId : int              │
│ - ayatAwal : int             │
│ - ayatAkhir : int            │
│ - targetRampung : date       │
│ - statusHafalan : enum       │
├──────────────────────────────┤
│ + updateStatus() : void      │
│ + calculateProgress() : int  │
│ + getDetailSurah() : Object  │
└──────────────────────────────┘
```

---

## 2. SEQUENCE DIAGRAM

### Definisi
Sequence Diagram adalah diagram yang menunjukkan interaksi antar objek dalam sistem dengan fokus pada urutan pesan yang dikirim dan diterima selama waktu tertentu.

### Tujuan
- Mengilustrasikan bagaimana objek berinteraksi dan dalam urutan apa
- Menunjukkan alur eksekusi sistem secara temporal
- Mendokumentasikan skenario use case
- Mengidentifikasi bottleneck dan race condition

### Komponen Utama

#### 1. **Actor (Aktor)**
Entitas eksternal yang berinteraksi dengan sistem (biasanya user atau sistem lain).
Digambarkan sebagai stickman atau persegi dengan label.

#### 2. **Object (Objek)**
Instansi kelas yang berinteraksi.
Format: `objectName : ClassName` atau hanya `ClassName`

#### 3. **Lifeline (Garis Hidup)**
Garis vertikal yang menunjukkan kehadiran objek selama periode waktu interaksi.

#### 4. **Message (Pesan)**
Komunikasi antar objek, dapat berupa:
- **Synchronous Call (Panggilan Sinkron)**: Garis dengan panah solid
  Pengirim menunggu respons sebelum melanjutkan
- **Asynchronous Call (Panggilan Asinkron)**: Garis dengan panah setengah
  Pengirim tidak menunggu respons
- **Return**: Garis putus-putus dengan label respons
- **Self Message**: Pesan yang dikirim objek ke dirinya sendiri

#### 5. **Activation Box (Kotak Aktivasi)**
Kotak persegi panjang pada lifeline yang menunjukkan periode saat objek sedang aktif/berjalan.

#### 6. **Fragment (Fragmen Interaksi)**
Menunjukkan logika kontrol:
- **alt (alternative)**: Seperti if-else
- **loop**: Pengulangan
- **par (parallel)**: Eksekusi paralel
- **seq (sequence)**: Urutan pasti
- **opt (option)**: Opsional (seperti if)

### Contoh Sequence Diagram untuk Login User

```
Actor(User) → LoginPage → AuthController → AuthModel → Database
    │             │              │              │          │
    │ Input email │              │              │          │
    │ & password  │              │              │          │
    │─────────────>              │              │          │
    │             │ POST /login  │              │          │
    │             │─────────────>              │          │
    │             │              │ login()     │          │
    │             │              │────────────>│          │
    │             │              │             │ Query    │
    │             │              │             │─────────>│
    │             │              │             │ User     │
    │             │              │             │<─────────│
    │             │              │ [Valid]     │          │
    │             │              │<────────────│          │
    │             │ Success      │             │          │
    │             │<─────────────│             │          │
    │ Redirect    │              │             │          │
    │<────────────│              │             │          │
    │ Dashboard   │              │             │          │
    ▼             ▼              ▼              ▼          ▼
```

Format notasi:
- `message()` : Synchronous call dengan aktivasi
- `» message()` : Asynchronous call
- `return value` : Return dari method

### Sequence Diagram untuk Use Case "Input Hafalan Santri"

```
Teacher → Dashboard → HafalanController → HafalanModel → Database
   │          │              │                 │           │
   │ Pilih    │              │                 │           │
   │ Santri   │              │                 │           │
   │─────────>│              │                 │           │
   │          │ Show Form    │                 │           │
   │          │<─────────────│                 │           │
   │ Input    │              │                 │           │
   │ Hafalan  │              │                 │           │
   │─────────>│ submitHafalan│                 │           │
   │          │─────────────>│ save()          │           │
   │          │              │────────────────>│           │
   │          │              │                 │ INSERT    │
   │          │              │                 │──────────>│
   │          │              │                 │ Success   │
   │          │              │                 │<──────────│
   │          │              │<────────────────│           │
   │          │ Success      │                 │           │
   │          │<─────────────│                 │           │
   │ Display  │              │                 │           │
   │ Konfirm. │              │                 │           │
   │<─────────│              │                 │           │
   ▼          ▼              ▼                 ▼           ▼

Loop [for each ayat]:
   │ Input    │              │                 │           │
   │ Ayat     │              │                 │           │
   │─────────>│ addAyat()    │                 │           │
   │          │─────────────>│ update()        │           │
   │          │              │────────────────>│           │
   │          │              │                 │ UPDATE    │
   │          │              │                 │──────────>│
   │          │              │                 │ Success   │
   │          │              │                 │<──────────│
   │          │ OK           │                 │           │
   │          │<─────────────│                 │           │
```

### Kombinasi dengan Fragment (alt/loop)

```
User → LoginController → AuthModel → Database
  │        │               │          │
  │ login()│               │          │
  │───────>│               │          │
  │        │ authenticate()│          │
  │        │──────────────>│          │
  │        │               │ Query    │
  │        │               │─────────>│
  │        │               │ result   │
  │        │               │<─────────│
  │        │ [alt] User exists
  │        │ [then] Verify password
  │        │───────┬─────────────────┬────
  │        │       │                 │
  │        │       │ [success]       │ [failed]
  │        │       │ return true     │ return false
  │        │       │ Login success   │ Login failed
  │        │       │ [else] User not found
  │        │       │ return false
  │        │       │ Error: invalid user
  │        │───────┴────────────────┤
  │ result │                        │
  │<──────┤                        │
  │        │                        │
```

---

## 3. ACTIVITY DIAGRAM

### Definisi
Activity Diagram adalah diagram yang menunjukkan alur aktivitas (workflow) dalam sistem, menampilkan urutan langkah-langkah yang diambil untuk menyelesaikan proses.

### Tujuan
- Mendeskripsikan proses bisnis dan workflow
- Menunjukkan alur keputusan dan percabangan
- Mengidentifikasi parallelism dan concurrency
- Mendokumentasikan algoritma kompleks
- Membantu dalam business process improvement

### Komponen Utama

#### 1. **Initial Node (Node Awal)**
Titik awal eksekusi activity.
Digambarkan sebagai: Filled circle (●)

#### 2. **Activity/Action (Aktivitas)**
Langkah atau pekerjaan yang dilakukan.
Format: `[Activity Name]`
Digambarkan sebagai: Rounded rectangle

#### 3. **Final Node (Node Akhir)**
Titik akhir eksekusi activity.
Digambarkan sebagai: Filled circle dengan ring di sekitarnya (⊚)

#### 4. **Decision/Guard (Keputusan)**
Titik percabangan berdasarkan kondisi.
Digambarkan sebagai: Diamond shape (◇)
- Setiap outgoing transition memiliki guard condition `[condition]`

#### 5. **Fork (Pemisahan)**
Menyebarkan alur ke multiple activities paralel.
Digambarkan sebagai: Garis horizontal tebal

#### 6. **Join (Penggabungan)**
Menunggu semua parallel activities selesai sebelum lanjut.
Digambarkan sebagai: Garis horizontal tebal

#### 7. **Swim Lane (Jalur Aktivitas)**
Mengelompokkan aktivitas berdasarkan actor atau department.
Digambarkan sebagai: Divisi vertikal atau horizontal

#### 8. **Transition/Flow (Transisi)**
Alur dari satu aktivitas ke aktivitas lain.
Digambarkan sebagai: Panah dengan label opsional

### Contoh Activity Diagram untuk "Proses Login"

```
● (Start)
  ↓
[Input Email dan Password]
  ↓
[Validasi Format Email]
  ↓
◇ Email Valid?
  ├─ [No] → [Tampilkan Error]
  │         ↓
  │       ◇ Retry?
  │         ├─ [Yes] → (kembali ke Input)
  │         └─ [No]  → [Exit]
  │                    ↓
  │                  ⊚ (End)
  │
  └─ [Yes] ↓
[Query Database untuk User]
  ↓
◇ User Exists?
  ├─ [No] → [Tampilkan Error: User tidak ditemukan]
  │         ↓
  │       [Exit atau Retry]
  │         ↓
  │       ⊚ (End)
  │
  └─ [Yes] ↓
[Hash Password Input]
  ↓
[Bandingkan dengan Hash di Database]
  ↓
◇ Password Cocok?
  ├─ [No] → [Increment Failed Attempt]
  │         ↓
  │       ◇ Failed Attempt > 3?
  │         ├─ [Yes] → [Lock Account]
  │         │         ↓
  │         │       [Tampilkan Error: Account Locked]
  │         │         ↓
  │         │       ⊚ (End)
  │         │
  │         └─ [No]  → [Tampilkan Error: Password Salah]
  │                    ↓
  │                  [Retry]
  │                    ↓
  │                  ⊚ (End)
  │
  └─ [Yes] ↓
[Generate Session Token]
  ↓
[Store Session di Database/Cache]
  ↓
[Update Last Login Timestamp]
  ↓
[Redirect ke Dashboard]
  ↓
⊚ (End)
```

### Contoh Activity Diagram dengan Swim Lane "Input Hafalan Santri"

```
Guru Lane | Admin Lane | Database Lane

●         |            |
│         |            |
└──[Login Aplikasi]    |
   │     |            |
   └──────┴─[Check Permission]
          │            |
          ◇ Is Admin?   |
          ├─ [No] Error |
          │            |
          └─ [Yes]     |
             │         |
             ├──────────┴─[Query Santri List]
             │                    │
             │         ◇ Data Valid?
             │         ├─ [No] Error
             │         └─ [Yes]
             │              │
          ┌──────────────────┘
          │
       [Show Santri List]
          │
       [Pilih Santri]
          │
       [Show Input Form]
          │
       [Input Ayat, Target, dll]
          │
       ◇ Data Valid?
       ├─ [No] [Show Error Message]
       │        │
       │        └──→ [Edit Data]
       │             ↓
       │          (kembali ke validasi)
       │
       └─ [Yes]
          │
          ├──────────→ [Save ke Database]
          │                    │
          │           ◇ Save Success?
          │           ├─ [No] [Rollback]
          │           │       ↓
          │           │     [Show Error]
          │           │       ↓
          │           │     [Retry]
          │           │       ↓
          │           │    ⊚ (End)
          │           │
          │           └─ [Yes]
          │                │
          ├────────────────┤
          │                │
       [Show Success Message]
          │
       ◇ Input More?
       ├─ [Yes] → (kembali ke Pilih Santri)
       │
       └─ [No]
          │
       [Logout]
          │
          ⊚ (End)
```

### Contoh Activity Diagram dengan Fork/Join "Proses Laporan Hafalan"

```
●
│
├─ [Input Filter: Santri, Surah, Tanggal]
│
├────────────────┬──────────────────┬─────────────────┐
│                │                  │                 │
│ Fork           │                  │                 │ Fork
│ (Parallel Processing)             │                 │
│                │                  │                 │
┤─ [Query Hafalan Data]             │                 ├─ [Query Penilaian Data]
│  │              │                  │                 │  │
│  └─ [Filter]    │                  │                 │  └─ [Aggregate]
│                 │                  │                 │
┤─ [Calculate Progress]             │                 ├─ [Compute Statistics]
│  │              │                  │                 │  │
│  └─ [Format]    │                  │                 │  └─ [Rank]
│                 │                  │                 │
└────────────────┴──────────────────┴─────────────────┘
                 │
              Join
              (Tunggu semua selesai)
              │
           ◇ Data Complete?
           ├─ [No] [Fetch Missing Data]
           │        │
           │        └→ (kembali ke Query)
           │
           └─ [Yes]
              │
           [Merge Data]
              │
           [Generate Report]
              │
           [Format Output (PDF/Excel)]
              │
           [Store to File System]
              │
           [Send Notification]
              │
           [Display to User]
              │
              ⊚ (End)
```

### Activity Diagram Patterns

#### 1. **Sequential Flow (Alur Berurutan)**
```
● → [Activity 1] → [Activity 2] → [Activity 3] → ⊚
```

#### 2. **Conditional Flow (Alur Bersyarat)**
```
● → [Check Condition] → ◇
                        ├─ [Yes] → [Activity A] → ⊚
                        └─ [No]  → [Activity B] → ⊚
```

#### 3. **Loop Flow (Alur Perulangan)**
```
● → [Activity 1] → ◇ Continue?
                   ├─ [Yes] → (kembali ke Activity 1)
                   └─ [No]  → ⊚
```

#### 4. **Parallel Flow (Alur Paralel)**
```
● → [Activity 1]
    ├──────────────────┬──────────────────┐
    │                  │                  │
    [Activity 2A]   [Activity 2B]   [Activity 2C]
    │                  │                  │
    └──────────────────┴──────────────────┘
    │
    [Activity 3] → ⊚
```

---

## PERBANDINGAN KETIGA DIAGRAM

| Aspek | Class Diagram | Sequence Diagram | Activity Diagram |
|-------|---------------|------------------|------------------|
| **Fokus** | Struktur Statis | Interaksi Dinamis | Alur Proses |
| **Perspektif** | OOP Structure | Object Behavior | Workflow/Process |
| **Waktu** | Tidak ada waktu | Ada dimensi waktu | Ada urutan waktu |
| **Penggunaan** | Design, Documentation | Use Case, Scenario | Business Process |
| **Detail** | Attributes & Methods | Messages & Calls | Activities & Decisions |
| **Relationships** | Inheritance, Association | Message Passing | Control Flow |

---

## BEST PRACTICES

### Class Diagram
1. Gunakan naming convention yang konsisten
2. Tunjukkan visibility dengan benar
3. Sertakan multiplicity pada association
4. Pisahkan concerns dengan baik
5. Hindari terlalu banyak inheritance levels

### Sequence Diagram
1. Mulai dengan actor atau komponen eksternal
2. Tunjukkan urutan yang jelas
3. Gunakan labels untuk messages yang jelas
4. Tampilkan return values jika penting
5. Gunakan fragments untuk logika kompleks
6. Hindari terlalu banyak messages (jika lebih dari 10-15, pertimbangkan split)

### Activity Diagram
1. Mulai dan akhiri dengan single node
2. Gunakan swim lanes untuk clarify responsibilities
3. Jangan campur swimlane dengan control flow yang kompleks
4. Gunakan decision diamonds untuk kondisi
5. Gunakan fork/join untuk parallelism
6. Hindari spaghetti diagram (terlalu banyak crossing lines)

---

## IMPLEMENTASI DALAM KODE

### Mapping Class Diagram ke Code

Dari Class Diagram:
```
┌────────────────────────┐
│      HafalanModel      │
├────────────────────────┤
│ - table : string       │
│ - primaryKey : string  │
├────────────────────────┤
│ + create() : boolean   │
│ + findById() : object  │
│ + update() : boolean   │
│ + delete() : boolean   │
└────────────────────────┘
```

Menjadi Code:
```php
class HafalanModel extends Model
{
    protected $table = 'hafalan';
    protected $primaryKey = 'hafalan_id';
    
    public function create($data) : bool
    {
        return $this->insert($data);
    }
    
    public function findById($id) : object
    {
        return $this->find($id);
    }
    
    public function update($id, $data) : bool
    {
        return $this->update($id, $data);
    }
    
    public function delete($id) : bool
    {
        return $this->delete($id);
    }
}
```

### Sequence Diagram Implementation

Dari Sequence Diagram, implementasi controller:
```php
// HafalanController.php
public function addHafalan()
{
    // 1. Validasi input
    if (!$this->validate([
        'santri_id' => 'required|numeric',
        'surah_id' => 'required|numeric',
    ])) {
        return $this->response->setJSON(['error' => 'Invalid input']);
    }
    
    // 2. Call model untuk save
    $hafalanModel = new HafalanModel();
    $result = $hafalanModel->create($this->request->getPost());
    
    // 3. Handle result
    if ($result) {
        return $this->response->setJSON(['success' => true]);
    } else {
        return $this->response->setJSON(['error' => 'Save failed']);
    }
}
```

### Activity Diagram Implementation

Dari Activity Diagram, implementasi business logic:
```php
public function processLogin()
{
    // Step 1: Input validation
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Decision: Invalid email
        return ['status' => false, 'message' => 'Invalid email format'];
    }
    
    // Step 2: Query user
    $userModel = new UserModel();
    $user = $userModel->where('email', $email)->first();
    
    if (!$user) {
        // Decision: User not found
        return ['status' => false, 'message' => 'User not found'];
    }
    
    // Step 3: Verify password
    if (!password_verify($password, $user['password'])) {
        // Decision: Password mismatch
        $user['failed_attempts'] = ($user['failed_attempts'] ?? 0) + 1;
        if ($user['failed_attempts'] >= 3) {
            // Fork: Update account status
            $userModel->update($user['user_id'], ['is_locked' => true]);
        }
        return ['status' => false, 'message' => 'Invalid password'];
    }
    
    // Step 4: Generate session
    $token = bin2hex(random_bytes(32));
    
    // Step 5: Store session
    // (parallel: update last login dan store token)
    $userModel->update($user['user_id'], [
        'last_login' => date('Y-m-d H:i:s'),
        'session_token' => $token
    ]);
    
    // Step 6: Redirect
    return ['status' => true, 'token' => $token];
}
```

---

## KESIMPULAN

- **Class Diagram**: Gunakan untuk merancang struktur sistem dan dokumentasi arsitektur
- **Sequence Diagram**: Gunakan untuk menjelaskan alur interaksi dan skenario use case
- **Activity Diagram**: Gunakan untuk mendeskripsikan workflow dan business process

Ketiga diagram ini saling melengkapi dan membantu dalam dokumentasi, design, dan komunikasi sistem yang lebih baik.
