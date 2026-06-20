CREATE TABLE skl (
    id_skl INT AUTO_INCREMENT PRIMARY KEY,
    jenjang VARCHAR(50),
    deskripsi TEXT
);

CREATE TABLE kd (
    id_kd INT AUTO_INCREMENT PRIMARY KEY,
    kode_kd VARCHAR(20),
    deskripsi TEXT,
    domain ENUM('kognitif','afektif','psikomotor'),
    id_skl INT,
    FOREIGN KEY (id_skl) REFERENCES skl(id_skl)
);

CREATE TABLE rpp (
    id_rpp INT AUTO_INCREMENT PR    IMARY KEY,
    sekolah VARCHAR(100),
    mata_pelajaran VARCHAR(100),
    kelas VARCHAR(20),
    semester VARCHAR(10),
    tahun_ajaran VARCHAR(20),
    guru VARCHAR(100),
    pendekatan_penilaian ENUM('PAP','PAN'),
    kkm INT
);

CREATE TABLE rpp_kd (
    id_rpp_kd INT AUTO_INCREMENT PRIMARY KEY,
    id_rpp INT,
    id_kd INT,
    FOREIGN KEY (id_rpp) REFERENCES rpp(id_rpp),
    FOREIGN KEY (id_kd) REFERENCES kd(id_kd)
);

CREATE TABLE rps (
    id_rps INT AUTO_INCREMENT PRIMARY KEY,
    program_studi VARCHAR(100),
    mata_kuliah VARCHAR(100),
    semester INT,
    sks INT,
    dosen_pengampu VARCHAR(100),
    tahun_akademik VARCHAR(20),
    pendekatan_penilaian ENUM('PAP','PAN')
);

CREATE TABLE rps_kd (
    id_rps_kd INT AUTO_INCREMENT PRIMARY KEY,
    id_rps INT,
    id_kd INT,
    FOREIGN KEY (id_rps) REFERENCES rps(id_rps),
    FOREIGN KEY (id_kd) REFERENCES kd(id_kd)
);

CREATE TABLE indikator (
    id_indikator INT AUTO_INCREMENT PRIMARY KEY,
    id_kd INT,
    deskripsi TEXT,
    FOREIGN KEY (id_kd) REFERENCES kd(id_kd)
);

CREATE TABLE teknik_penilaian (
    id_teknik INT AUTO_INCREMENT PRIMARY KEY,
    nama_teknik VARCHAR(50)
);

CREATE TABLE instrumen_penilaian (
    id_instrumen INT AUTO_INCREMENT PRIMARY KEY,
    id_indikator INT,
    id_teknik INT,
    jenis_instrumen VARCHAR(50),
    FOREIGN KEY (id_indikator) REFERENCES indikator(id_indikator),
    FOREIGN KEY (id_teknik) REFERENCES teknik_penilaian(id_teknik)
);

CREATE TABLE checklist_observasi (
    id_checklist INT AUTO_INCREMENT PRIMARY KEY,
    id_instrumen INT,
    pernyataan TEXT,
    skor_maks INT,
    FOREIGN KEY (id_instrumen) REFERENCES instrumen_penilaian(id_instrumen)
);

