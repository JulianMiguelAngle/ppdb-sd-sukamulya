<?php

namespace App\Controller;

use App\Service\UserParentService;
use Exception;

class ParentController
{
    private UserParentService $userParentService;

    public function __construct(UserParentService $userParentService)
    {
        $this->userParentService = $userParentService;
    }

    public function loginView(): void
    {
        if (!isset($_COOKIE['X-PPDB-TOKEN'])) {
            require_once VIEW_PATH . 'Parent/Login/index.php';
            exit();
        }
        header("Location: /beranda");
    }

    public function registerView(): void
    {
        if (!isset($_COOKIE['X-PPDB-TOKEN'])) {
            require_once VIEW_PATH . 'Parent/Register/index.php';
            exit();
        }
        header("Location: /beranda");
    }

    public function beranda(): void {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();

        $authData = $_REQUEST['user_auth'];

        if (!isset($authData['uid'])) {
            throw new Exception("Sesi tidak valid.");
        }

        $registration = $this->userParentService->getStatusPendaftaran($authData['uid']);
        $studentSummary = $this->userParentService->getStudentSummary($authData['uid']);
        $studentName = $authData['nama'];
        
        require_once VIEW_PATH . 'Parent/Home/index.php';
    }

    public function studentFormStage1(): void {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();

        $authData = $_REQUEST['user_auth'];

        if (!isset($authData['uid'])) {
            throw new Exception("Sesi tidak valid.");
        }

        $formStage1 = $this->userParentService->getFormDataStage1($authData['uid']);

        require_once VIEW_PATH . 'Parent/Student Form/Tahap1/index.php';
    }

    public function login(): void
    {
        $whatsapp = $_POST['whatsapp'] ?? '';
        $password = $_POST['password'] ?? '';

        try {
            $token = $this->userParentService->login($whatsapp, $password);

            setcookie("X-PPDB-TOKEN", $token, [
                'expires' => time() + 86400,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            header("Location: /beranda");
            exit();

        } catch (Exception $e) {
            // if (session_status() === PHP_SESSION_NONE) session_start();
            // $_SESSION['error'] = $e->getMessage();
            die("Error Terdeteksi: " . $e->getMessage());

            header("Location: /masuk");
            exit();
        }
    }

    public function register(): void
    {
        $whatsapp = $_POST['whatsapp'] ?? '';
        $password = $_POST['password'] ?? '';
        $namaSiswa = $_POST['nama_siswa'] ?? '';

        try {
            echo "Registering user with WhatsApp: $whatsapp, Name: $namaSiswa, Password: $password";
            $this->userParentService->createAccount($whatsapp, $password, $namaSiswa);
            header("Location: /masuk");
            exit();

        } catch (Exception $e) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['error'] = $e->getMessage();

            header("Location: /daftar");
            exit();
        }
    }

    public function logout(): void {
        $this->userParentService->logout();
        header("Location: /masuk");
        exit();
    }

    public function stage1(): void
    {
        // 1. Proteksi Auth (Memastikan wali murid sudah login)
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();

        // 2. Ambil data dari Middleware (UID) dan Form (POST)
        $authData = $_REQUEST['user_auth'];
        $requestData = $_POST;

        try {
            // 3. Jalankan proses update melalui Service
            $this->userParentService->updateStage1($authData['uid'], $requestData);

            // 4. Redirect (Bisa ke tahap 2 atau kembali ke beranda dengan pesan sukses)
            // Gunakan session jika ada untuk flash message
            $tujuan = $_POST['navigasi'] ?? 'next';

            if ($tujuan === 'home') {
                header("Location: /beranda");
            } else {
                header("Location: /data-calon-siswa/tahap-2"); // Ke tahap berikutnya
            }
            exit();

        } catch (\Exception $e) {
            // Jika gagal, tampilkan kembali form dengan pesan error
            $error = $e->getMessage();
            require_once VIEW_PATH . 'Parent/Student Form/Tahap1/index.php';
        }
    }

    /**
     * Menampilkan Form Tahap 2: Alamat (GET)
     */
    public function studentFormStage2(): void {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        // Ambil data alamat
        $formStage2 = $this->userParentService->getFormDataStage2($authData['uid']);

        // Mengarah ke folder Tahap2 yang baru kamu buat
        require_once VIEW_PATH . 'Parent/Student Form/Tahap2/index.php';
    }

    /**
     * Memproses simpan Tahap 2 (POST)
     */
    public function stage2(): void
    {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        try {
            $this->userParentService->updateStage2($authData['uid'], $_POST);
            
            // Lanjut ke Tahap 3 (Data Orang Tua)
            $nav = $_POST['navigasi'] ?? 'next';

            if ($nav === 'home') {
                header("Location: /beranda");
            } elseif ($nav === 'prev') {
                header("Location: /data-calon-siswa/tahap-1");
            } else {
                header("Location: /data-calon-siswa/tahap-3"); // Lanjut ke Data Orang Tua
            }
            exit();

        } catch (\Exception $e) {
            $error = $e->getMessage();
            $formStage2 = $this->userParentService->getFormDataStage2($authData['uid']);
            require_once VIEW_PATH . 'Parent/Student Form/Tahap2/index.php';
        }
    }

     /**
     * Menampilkan Form Tahap 3 (GET)
     */
    public function studentFormStage3(): void {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        if (!isset($authData['uid'])) throw new \Exception("Sesi tidak valid.");

        // Mengambil data spesifik Tahap 3
        $formStage3 = $this->userParentService->getFormDataStage3($authData['uid']);

        // Menampilkan view di folder Tahap2
        require_once VIEW_PATH . 'Parent/Student Form/Tahap3/index.php';
    }

    /**
     * Memproses simpan data Tahap 2 (POST)
     */
    public function stage3(): void
    {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        try {
            // Memanggil service updateStage3 dengan data POST
            $this->userParentService->updateStage3($authData['uid'], $_POST);

            $nav = $_POST['navigasi'] ?? 'next';

            if ($nav === 'home') {
                header("Location: /beranda");
            } elseif ($nav === 'prev') {
                header("Location: /data-calon-siswa/tahap-2"); // Kembali ke Alamat
            } else {
                header("Location: /data-calon-siswa/tahap-4"); // Lanjut ke Tahap Terakhir
            }
            exit();

        } catch (\Exception $e) {
            $error = $e->getMessage();
            // Jika gagal, ambil data lagi dan tampilkan kembali view Tahap 3
            $formStage3 = $this->userParentService->getFormDataStage3($authData['uid']);
            require_once VIEW_PATH . 'Parent/Student Form/Tahap3/index.php';
        }
    }

    public function studentFormStage4(): void 
    {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        if (!isset($authData['uid'])) {
            throw new Exception("Sesi tidak valid.");
        }

        $formStage4 = $this->userParentService->getFormDataStage4($authData['uid']);

        require_once VIEW_PATH . 'Parent/Student Form/Tahap4/index.php';
    }

    /**
     * Memproses simpan Tahap 4 dan navigasi (POST)
     */
    public function stage4(): void
    {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        try {
            // Menjalankan proses update Stage 4
            $this->userParentService->updateStage4($authData['uid'], $_POST);

            $nav = $_POST['navigasi'] ?? 'next';

            if ($nav === 'home') {
                header("Location: /beranda");
            } elseif ($nav === 'prev') {
                header("Location: /data-calon-siswa/tahap-3");
            } else {
                // Setelah tahap 4 selesai, lanjut ke halaman Unggah Berkas
                header("Location: /unggah-berkas"); 
            }
            exit();

        } catch (\Exception $e) {
            $error = $e->getMessage();
            $formStage4 = $this->userParentService->getFormDataStage4($authData['uid']);
            require_once VIEW_PATH . 'Parent/Student Form/Tahap4/index.php';
        }
    }

    public function studentFormDocument(): void 
    {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        $documents = $this->userParentService->getDocument($authData['uid']);

        require_once VIEW_PATH . 'Parent/Document Form/index.php';
    }

    /**
     * Memproses pengiriman berkas (POST)
     */
    public function document(): void
    {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        try {
            // Kirim $_FILES ke service
            $this->userParentService->updateDocument($authData['uid'], $_FILES);

            $nav = $_POST['navigasi'] ?? 'next';

            if ($nav === 'home') {
                header("Location: /beranda");
            } elseif ($nav === 'bukti-pendaftaran') {
                header("Location: /bukti-pendaftaran");
            } else {
                // Selesai semua proses, balik ke beranda
                header("Location: /beranda"); 
            }
            exit();

        } catch (Exception $e) {
            $error = $e->getMessage();
            $documents = $this->userParentService->getDocument($authData['uid']);
            require_once VIEW_PATH . 'Parent/Document Form/index.php';
        }
    }

    public function studentRegistrationProof(): void 
    {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        try {
            // Memanggil fungsi baru agar tidak bentrok
            $regStatus = $this->userParentService->getRegistrationResultStatus($authData['uid']);
            $studentSummary = $this->userParentService->getStudentSummary($authData['uid']);

            // Arahkan ke view utama bukti pendaftaran
            require_once VIEW_PATH . 'Parent/Registration Proof/index.php';
            
        } catch (Exception $e) {
            $error = $e->getMessage();
            header("Location: /beranda");
            exit();
        }
    }

    public function downloadProof(): void
    {
        $auth = new \App\Middleware\AuthMiddleware();
        $auth->before();
        $authData = $_REQUEST['user_auth'];

        try {
            // Memanggil fungsi generate PDF di service
            $this->userParentService->generatePdfProof($authData['uid']);
        } catch (Exception $e) {
            // Jika gagal, arahkan kembali ke halaman bukti dengan pesan error
            $_SESSION['error'] = $e->getMessage();
            header("Location: /bukti-pendaftaran");
            exit();
        }
    }
}