<?php

namespace App\Service;

use App\Repository\UserStaffRepository;
use App\Repository\UserParentRepository;
use Firebase\JWT\JWT;
use Exception;

class UserStaffService
{
    private UserStaffRepository $userStaffRepository;
    private UserParentRepository $userParentRepository;

    private string $secretKey = "8076466db927ee32ac7176c0b46695d7097a80bdbf379670"; 

    // Update Constructor untuk menerima kedua repository
    public function __construct(
        UserStaffRepository $userStaffRepository, 
        UserParentRepository $userParentRepository
    ) {
        $this->userStaffRepository = $userStaffRepository;
        $this->userParentRepository = $userParentRepository;
    }

    public function login(string $username, string $password): string
    {
        $staff = $this->userStaffRepository->findByUsername($username);

        if (!$staff) {
            throw new Exception("Username atau kata sandi salah.");
        }

        // Verifikasi password (asumsi di DB sudah di-hash)
        if (!password_verify($password, $staff->password)) {
            throw new Exception("Username atau kata sandi salah.");
        }

        // Payload JWT
        $payload = [
            'uid' => $staff->id,
            'username' => $staff->username,
            'role' => 'staff',
            'iat' => time(),
            'exp' => time() + (60 * 60 * 8) // Berlaku 8 jam kerja
        ];

        return JWT::encode($payload, $this->secretKey, 'HS256');
    }


    /**
 * Mendapatkan ringkasan statistik untuk Dashboard Staff
 */
    public function getStatistikPendaftar(): object
    {
        // 1. Total Seluruh Pendaftar
        $total = $this->userParentRepository->countByCondition();

        // 2. Total Terverifikasi (Sudah divalidasi, baik diterima maupun ditolak)
        $terverifikasi = $this->userParentRepository->countByCondition(
            "status_verifikasi IN (?, ?)", ['Verified', 'Rejected']
        );

        // 3. Siswa Diterima (Final lolos seleksi)
        $diterima = $this->userParentRepository->countByCondition(
            "status_verifikasi = ?", ['Verified']
        );

        // 4. Pendaftaran Ditolak
        $ditolak = $this->userParentRepository->countByCondition(
            "status_verifikasi = ?", ['Rejected']
        );

        // 5. Berkas Belum Lengkap (Jika ada salah satu file wajib yang masih NULL)
        // Sesuai field di Model UserParent
        $belumLengkap = $this->userParentRepository->countByCondition(
            "file_akte_kelahiran IS NULL OR file_kk IS NULL OR file_pas_foto IS NULL"
        );

        return (object) [
            'total_pendaftar' => $total,
            'total_terverifikasi' => $terverifikasi,
            'siswa_diterima' => $diterima,
            'pendaftaran_ditolak' => $ditolak,
            'berkas_belum_lengkap' => $belumLengkap
        ];
    }

    /**
 * Mendapatkan daftar pendaftar dengan filter status dan pencarian
 */
    public function getRegistrants(string $status = 'all', string $search = ''): array
    {
        $where = [];
        $params = [];

        // 1. Filter Berdasarkan Status
        if ($status === 'pending') {
            $where[] = "status_verifikasi = 'Pending'";
        } elseif ($status === 'incomplete') {
            // Logika dokumen belum lengkap (salah satu NULL)
            $where[] = "(file_akte_kelahiran IS NULL OR file_kk IS NULL OR file_pas_foto IS NULL)";
        } elseif ($status === 'verified') {
            $where[] = "status_verifikasi = 'Verified'";
        } elseif ($status === 'rejected') {
            $where[] = "status_verifikasi = 'Rejected'";
        }

        // 2. Filter Berdasarkan Pencarian (Nama atau NIK)
        if (!empty($search)) {
            $where[] = "(nama_siswa LIKE ? OR nik_siswa LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $whereClause = !empty($where) ? implode(" AND ", $where) : "";

        // Memanggil fungsi repository untuk mengambil data asli
        return $this->userParentRepository->findAllWithFilter($whereClause, $params);
    }
    
    public function verifyRegistrant(int $userId, string $status): void
    {
        $allowedStatus = ['Verified', 'Rejected', 'Pending'];
        if (!in_array($status, $allowedStatus)) {
            throw new Exception("Status verifikasi tidak valid.");
        }

        $this->userParentRepository->updateVerificationStatus($userId, $status);
    }

    public function logout(): void {
        // Menghapus cookie staff
        setcookie("X-STAFF-TOKEN", "", time() - 3600, "/");

        unset($_COOKIE['X-STAFF-TOKEN']);
    }
}