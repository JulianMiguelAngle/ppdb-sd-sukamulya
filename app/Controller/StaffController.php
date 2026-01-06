<?php

namespace App\Controller;
use App\Middleware\StaffAuthMiddleware;
use App\Service\UserStaffService;
use Exception;

class StaffController
{
    private UserStaffService $userStaffService;

    public function __construct(UserStaffService $userStaffService)
    {
        $this->userStaffService = $userStaffService;
    }

    public function loginView(): void
    {
       if (!isset($_COOKIE['X-STAFF-TOKEN'])) {
            require_once VIEW_PATH . 'Staff/Login/index.php'; // PASTIKAN PATH INI BENAR
            exit();
        }

        // Jika entah bagaimana masih ada token, baru lempar ke dashboard
        header("Location: /staff/dashboard");
    }

    /**
     * Memproses request login staff (POST)
     */
    public function login(): void
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        try {
            $token = $this->userStaffService->login($username, $password);

            // Simpan token ke cookie khusus staff
            setcookie("X-STAFF-TOKEN", $token, time() + (60 * 60 * 8), "/", "", false, true); // HttpOnly aktif

            header("Location: /staff/dashboard");
            exit();

        } catch (Exception $e) {
            $error = $e->getMessage();
            require_once VIEW_PATH . 'Staff/Login/index.php';
        }
    }

    public function logout(): void 
    {
        $this->userStaffService->logout();

        // Tambahkan header untuk mencegah cache browser
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");

        header("Location: /staff/masuk");
        exit();
    }

    public function dashboard(): void
    {
        // Proteksi akses hanya untuk Staff
        $auth = new StaffAuthMiddleware();
        $auth->before();

        $staffData = $_REQUEST['staff_auth'];

        try {
            // Mengambil data statistik dari service
            $stats = $this->userStaffService->getStatistikPendaftar();

            // Nama staff untuk sapaan di header
            $username = $staffData['username'];

            // Menampilkan view dashboard staff
            require_once VIEW_PATH . 'Staff/Dashboard/index.php';

        } catch (Exception $e) {
            die("Gagal memuat dashboard: " . $e->getMessage());
        }
    }

    public function registrant(): void
    {
        // Proteksi akses hanya untuk Staff
        $auth = new StaffAuthMiddleware();
        $auth->before();

        $staffData = $_REQUEST['staff_auth'];
        $status = $_GET['status'] ?? 'all';
        $search = $_GET['search'] ?? '';

        try {
            // Mengambil data pendaftar asli dari database melalui Service
            $registrants = $this->userStaffService->getRegistrants($status, $search);

                // Menampilkan view dengan data yang sudah difilter
            require_once VIEW_PATH . 'Staff/Registrant/index.php';

        } catch (Exception $e) {
            die("Gagal memuat data pendaftar: " . $e->getMessage());
        }
    }

    public function verify(): void
    {
        $auth = new StaffAuthMiddleware();
        $auth->before();

        $userId = $_POST['id'] ?? null;
        $status = $_POST['status'] ?? null;
        
        // Simpan filter saat ini agar setelah redirect posisi tidak berubah
        $currentStatusFilter = $_GET['status'] ?? 'all';

        try {
            if ($userId && $status) {
                $this->userStaffService->verifyRegistrant((int)$userId, $status);
            }
            
            // Redirect kembali dengan parameter filter yang sama
            header("Location: /staff/manajemen-pendaftar?status=" . $currentStatusFilter);
            exit();

        } catch (Exception $e) {
            die("Gagal memperbarui verifikasi: " . $e->getMessage());
        }
    }
}