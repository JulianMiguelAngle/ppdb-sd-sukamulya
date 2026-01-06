<?php

namespace App\Model;

class UserParent
{
    public ?int $id = null;

    // 1. Data Otentikasi & Kontak
    public ?string $whatsapp = null;
    public ?string $password = null;

    // Identitas Pribadi Siswa
    public ?string $nama_siswa = null;
    public ?string $nik_siswa = null;
    public ?string $tempat_lahir_siswa = null;
    public ?string $tanggal_lahir_siswa = null;
    public ?string $agama_siswa = null;
    public ?string $jenis_kelamin = null;

    // 3. Identitas Bapak
    public ?string $nama_bapak = null;
    public ?string $tanggal_lahir_bapak = null;
    public ?string $pendidikan_bapak = null;
    public ?string $pekerjaan_bapak = null;
    public ?string $penghasilan_bapak = null;

    // 4. Identitas Ibu
    public ?string $nama_ibu = null;
    public ?string $tanggal_lahir_ibu = null;
    public ?string $pendidikan_ibu = null;
    public ?string $pekerjaan_ibu = null;
    public ?string $penghasilan_ibu = null;

    // 5. Identitas Wali (jika ada)
    public ?string $nama_wali = null;
    public ?string $tanggal_lahir_wali = null;
    public ?string $pendidikan_wali = null;
    public ?string $pekerjaan_wali = null;
    public ?string $penghasilan_wali = null;
    public ?string $hubungan_wali = null;

    // 6. Informasi Tempat Tinggal
    public ?string $alamat_lengkap = null;
    public ?string $rt = null;
    public ?string $rw = null;
    public ?string $kecamatan = null;
    public ?string $kode_pos = null;
    public ?string $tinggal_bersama = null; // Contoh: Orang Tua, Wali, dsb.

    public ?string $sekolah_asal = null;
    public ?string $tahun_lulus_asal = null;
    public ?string $alamat_sekolah_asal = null;
    public ?string $jalur_pendaftaran = null; // ENUM('Zonasi', 'Reguler', 'Afirmasi')

    // 7. File Dokumen Berkas
    // Disimpan dalam bentuk string (path/nama file di server)
    public ?string $file_akte_kelahiran = null;
    public ?string $file_kk = null;
    public ?string $file_pas_foto = null;
    public ?string $file_ktp_orang_tua = null;

    // 8. Aksi Verifikasi
    // Untuk menampung status 'Terima' atau 'Tolak' dari Staff
    public ?string $status_verifikasi = 'Pending'; // Default: Pending

    // Timestamps
    public ?string $created_at = null;
    public ?string $updated_at = null;

    /**
     * Memetakan data dari form registrasi awal
     */
    public function mapFromRegister(array $data): void
    {
        $this->whatsapp = $data['whatsapp'] ?? null;
        $this->nama_lengkap = $data['nama_pendaftar'] ?? null; 
        $this->password = $data['password'] ?? null;
    }

    public function getStatusBerkas(): string 
    {
        if (
            $this->file_akte_kelahiran &&
            $this->file_kk &&
            $this->file_pas_foto &&
            $this->file_ktp_orang_tua    
        ) {
            return "Sudah Lengkap";
        }
        return "Belum Lengkap";
    }

    public function isFormulirLengkap(): bool
    {
        return (
            // 1. Identitas Siswa
            $this->nama_siswa && $this->nik_siswa && 
            $this->tempat_lahir_siswa && $this->tanggal_lahir_siswa && $this->agama_siswa &&

            // 2. Identitas Bapak
            $this->nama_bapak && $this->tanggal_lahir_bapak && 
            $this->pendidikan_bapak && $this->pekerjaan_bapak && $this->penghasilan_bapak &&

            // 3. Identitas Ibu
            $this->nama_ibu && $this->tanggal_lahir_ibu && 
            $this->pendidikan_ibu && $this->pekerjaan_ibu && $this->penghasilan_ibu &&

            // 4. Informasi Tempat Tinggal
            $this->alamat_lengkap && $this->rt && $this->rw && 
            $this->kecamatan && $this->kode_pos && $this->tinggal_bersama
        ) ? true : false;
    }
}