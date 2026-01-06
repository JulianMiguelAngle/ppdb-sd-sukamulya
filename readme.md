# PPDB Online - SDN Suka Mulya

Sistem Informasi Penerimaan Peserta Didik Baru (PPDB) berbasis web untuk SDN Suka Mulya. Proyek ini dikembangkan sebagai bagian dari tugas akhir untuk mengevaluasi *usability* menggunakan metode *System Usability Scale* (SUS).

## 🚀 Prasyarat Sistem

Sebelum menjalankan proyek, pastikan perangkat kamu sudah terpasang:

* **PHP**: Versi 8.1 atau lebih baru.
* **Composer**: Untuk manajemen *dependencies* (Dompdf, Firebase JWT).
* **MySQL/MariaDB**: Sebagai sistem manajemen basis data.
* **Web Server**: PHP Built-in server atau Apache/Nginx.

---

## 🛠️ Langkah Instalasi

### 1. Kloning Repositori

```bash
git clone https://github.com/username/ppdb-sd-sukamulya.git
cd ppdb-sd-sukamulya

```

### 2. Instalasi Dependencies

Gunakan Composer untuk mengunduh semua *library* yang diperlukan:

```bash
composer install

```

### 3. Konfigurasi Database

1. Buka panel manajemen *database* kamu (phpMyAdmin/TablePlus).
2. Buat *database* baru dengan nama `ppdb_sukamulya`.
3. Impor struktur tabel dari file SQL yang tersedia:
* **Lokasi File**: `app/Model/database.sql`
* **Perintah (CLI)**:
```bash
mysql -u root -p ppdb_sukamulya < app/Model/database.sql

```





### 4. Pengaturan Koneksi

Sesuaikan kredensial *database* pada file konfigurasi:

* **File**: `app/Config/Database.php`
* Pastikan `dbname`, `user`, dan `password` sudah sesuai dengan lingkungan lokal kamu.

---

## 🏃 Menjalankan Aplikasi

Kamu bisa menggunakan PHP *Built-in Server* untuk menjalankan aplikasi pada *port* 5858:

```bash
php -S localhost:5858 -t public

```

Setelah dijalankan, akses aplikasi melalui browser di:

* **Panel Wali Murid**: `http://localhost:5858/masuk`
* **Panel Staff**: `http://localhost:5858/staff/masuk`

---

## 🔑 Kredensial Akses (Default)

| Role | Username | Password |
| --- | --- | --- |
| **Staff/Admin** | `Prabowo2025` | `NanemSawit2026` |
| **Wali Murid** | (Silakan daftar melalui menu `/daftar`) | - |

---

## 📁 Struktur Folder Utama

* `app/App/`: Logika *Core* dan *Router*.
* `app/Controller/`: Pengendali alur aplikasi.
* `app/Service/`: Logika bisnis (Otentikasi, Verifikasi, PDF).
* `app/Repository/`: Query langsung ke database.
* `app/View/`: Template antarmuka (UI/UX).
* `public/`: *Entry point* aplikasi dan aset statis.

---

## 📜 Lisensi

Proyek ini dikembangkan untuk keperluan akademik/skripsi.

### **Saran Tambahan untuk Julian:**

Pastikan file `database.sql` di folder `app/Model/` sudah mencakup semua tabel yang telah kita buat (tabel `parents` dan tabel `staff`) agar orang lain (atau dosen penguji) bisa langsung menjalankan sistem tanpa kendala *error table not found*.