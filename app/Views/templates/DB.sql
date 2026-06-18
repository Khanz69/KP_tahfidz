-- ===============================
-- 1️⃣ Tabel Def_Riwayat (Master Jenis Riwayat)
-- ===============================
CREATE TABLE Def_Riwayat (
    Id INT NOT NULL AUTO_INCREMENT,
    Jenis_Riwayat VARCHAR(30) NOT NULL,
    PRIMARY KEY (Id)
);

CREATE TABLE Data_Diri(
    Id INT NOT NULL AUTO_INCREMENT,
    Nama VARCHAR(30),
    Tempat_Lahir VARCHAR(30),
    Tanggal_Lahir date,
    Contact VARCHAR(30),
    PRIMARY KEY (Id)
);

INSERT INTO Data_Diri(Id, Nama, Tempat_Lahir, Tanggal_Lahir, Contact)
VALUES (1, "N. Abdillah Ramadlan", "Sukabumi","2004-10-24","0812-8573-2977");

-- Isi data dasar jenis riwayat
INSERT INTO Def_Riwayat (Jenis_Riwayat) VALUES 
('Pendidikan'),
('Pekerjaan'),
('Magang'),
('Proyek');

-- ===============================
-- 2️⃣ Tabel Skills
-- ===============================
CREATE TABLE Skills (
    Id INT NOT NULL AUTO_INCREMENT,
    Method VARCHAR(30) NOT NULL,
    Tingkatan VARCHAR(10),
    PRIMARY KEY (Id)
);


-- ===============================
-- 3️⃣ Tabel Riwayat (Detail Riwayat berdasarkan Jenis)
-- ===============================
CREATE TABLE Riwayat (
    Id INT NOT NULL AUTO_INCREMENT,
    Id_Riwayat INT NOT NULL,              -- FK ke Def_Riwayat
    Periode YEAR NOT NULL,
    Akhir YEAR DEFAULT NULL,
    Tempat VARCHAR(50) NOT NULL,
    Program VARCHAR(50),
    Deskripsi TEXT,
    PRIMARY KEY (Id),
    CONSTRAINT fk_jenis_riwayat
        FOREIGN KEY (Id_Riwayat) REFERENCES Def_Riwayat(Id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);
