CREATE DATABASE ppdb_sukamulya;

USE ppdb_sukamulya;

CREATE TABLE parents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- Data Akun
    whatsapp VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,

    -- 1. Identitas Pribadi Siswa
    nama_siswa VARCHAR(255) NOT NULL,
    nik_siswa VARCHAR(20) NULL,
    tempat_lahir_siswa VARCHAR(100) NULL,
    tanggal_lahir_siswa DATE NULL,
    agama_siswa VARCHAR(50) NULL,

    -- 2. Informasi Tempat Tinggal
    alamat_lengkap TEXT NULL,
    rt VARCHAR(5) NULL,
    rw VARCHAR(5) NULL,
    kecamatan VARCHAR(100) NULL,
    kode_pos VARCHAR(10) NULL,
    tinggal_bersama VARCHAR(50) NULL, 

    -- 3. Data Ayah
    nama_ayah VARCHAR(255) NULL,
    tanggal_lahir_ayah DATE NULL,
    pendidikan_ayah VARCHAR(50) NULL,
    pekerjaan_ayah VARCHAR(100) NULL,
    penghasilan_ayah VARCHAR(100) NULL,

    -- 4. Data Ibu
    nama_ibu VARCHAR(255) NULL,
    tanggal_lahir_ibu DATE NULL,
    pendidikan_ibu VARCHAR(50) NULL,
    pekerjaan_ibu VARCHAR(100) NULL,
    penghasilan_ibu VARCHAR(100) NULL,

    -- 5. Data Wali
    nama_wali VARCHAR(255) NULL,
    tanggal_lahir_wali DATE NULL,
    pendidikan_wali VARCHAR(50) NULL,
    pekerjaan_wali VARCHAR(100) NULL,
    penghasilan_wali VARCHAR(100) NULL,
    hubungan_wali VARCHAR(50) NULL, -- Contoh: Kakek, Paman, Kakak

    -- 6. Riwayat Pendidikan & Berkas
    sekolah_asal VARCHAR(255) NULL,
    tahun_lulus_asal INT NULL,
    alamat_sekolah_asal TEXT NULL,
    jalur_pendaftaran ENUM('Zonasi', 'Reguler', 'Afirmasi') NULL,
    file_akte_kelahiran VARCHAR(255) NULL,
    file_kk VARCHAR(255) NULL,
    file_pas_foto VARCHAR(255) NULL,
    file_ktp_orang_tua VARCHAR(255) NULL,

    -- Status Sistem
    status_verifikasi ENUM('Pending', 'Verified', 'Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


ALTER TABLE parents 
ADD COLUMN jenis_kelamin VARCHAR(20) NULL AFTER nik_siswa;

ALTER TABLE parents 
    RENAME COLUMN nama_ayah TO nama_bapak,
    RENAME COLUMN tanggal_lahir_ayah TO tanggal_lahir_bapak,
    RENAME COLUMN pendidikan_ayah TO pendidikan_bapak,
    RENAME COLUMN pekerjaan_ayah TO pekerjaan_bapak,
    RENAME COLUMN penghasilan_ayah TO penghasilan_bapak;
    
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO staff (username, password) 
VALUES ("Prabowo2025", "$2y$10$4lCXHN1ifzc0JtA.sMN2A.FHhjc1XTiyNLQxxA02NOLvDlxkcQTYi"); # NanemSawit2026